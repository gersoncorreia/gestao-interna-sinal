<?php

namespace App\Services;

use App\Models\DriveAllowedFolder;
use App\Models\DriveConnection;
use App\Models\MediaAsset;
use App\Models\MediaAssetVersion;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * Seção 108.2 e 108.3 — Conector oficial do Google Drive (OAuth 2.0 somente leitura)
 * com lista de pastas autorizadas no servidor, revogação ao desconectar e modo demo transparente.
 */
class GoogleDriveService
{
    public const READ_ONLY_SCOPE = 'https://www.googleapis.com/auth/drive.readonly';

    public function __construct(private readonly AuditService $audit)
    {
    }

    public function hasOAuthCredentialsConfigured(): bool
    {
        return !empty(config('services.google_drive.client_id'))
            && !empty(config('services.google_drive.client_secret'))
            && !empty(config('services.google_drive.redirect_uri'));
    }

    public function buildAuthorizationUrl(string $state): ?string
    {
        if (!$this->hasOAuthCredentialsConfigured()) {
            return null;
        }

        $params = http_build_query([
            'client_id' => config('services.google_drive.client_id'),
            'redirect_uri' => config('services.google_drive.redirect_uri'),
            'response_type' => 'code',
            'scope' => self::READ_ONLY_SCOPE,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state,
        ]);

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . $params;
    }

    public function exchangeCodeAndConnect(DriveConnection $connection, string $code, User $actor): DriveConnection
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google_drive.client_id'),
            'client_secret' => config('services.google_drive.client_secret'),
            'redirect_uri' => config('services.google_drive.redirect_uri'),
            'grant_type' => 'authorization_code',
        ]);

        if (!$response->successful()) {
            $connection->update([
                'status' => 'error',
                'last_error' => 'Falha OAuth Google Drive: ' . $response->body(),
            ]);

            return $connection;
        }

        $data = $response->json();

        $connection->update([
            'status' => 'connected',
            'access_token_encrypted' => Crypt::encryptString($data['access_token'] ?? ''),
            'refresh_token_encrypted' => isset($data['refresh_token']) ? Crypt::encryptString($data['refresh_token']) : $connection->refresh_token_encrypted,
            'token_expires_at' => now()->addSeconds((int) ($data['expires_in'] ?? 3600)),
            'read_only' => true,
            'last_error' => null,
            'configured_by' => $actor->id,
        ]);

        $this->audit->log('drive.connected', 'drive_admin', 'connect', $connection, null, ['status' => 'connected'], null, null, $actor);

        return $connection;
    }

    public function disconnect(DriveConnection $connection, User $actor): void
    {
        $oldStatus = $connection->status;

        // Se houver token real, tenta revogar no endpoint oficial do Google
        if ($connection->access_token_encrypted) {
            try {
                $token = Crypt::decryptString($connection->access_token_encrypted);
                Http::asForm()->post('https://oauth2.googleapis.com/revoke', ['token' => $token]);
            } catch (\Throwable) {
                // Continua limpeza local mesmo se o token já estiver expirado
            }
        }

        $connection->update([
            'status' => 'disconnected',
            'access_token_encrypted' => null,
            'refresh_token_encrypted' => null,
            'token_expires_at' => null,
            'last_sync_status' => 'disconnected',
        ]);

        // Marca ativos vinculados à conexão como indisponíveis na origem sem apagar histórico nem versões congeladas
        MediaAsset::where('drive_connection_id', $connection->id)
            ->update(['availability_status' => 'unavailable']);

        $this->audit->log(
            'drive.disconnected',
            'drive_admin',
            'disconnect',
            $connection,
            ['status' => $oldStatus],
            ['status' => 'disconnected'],
            null,
            null,
            $actor
        );
    }

    /**
     * Sincroniza apenas pastas presentes na lista de pastas autorizadas (nunca o Drive inteiro).
     *
     * @return array{indexed: int, updated: int, unavailable: int, message: string}
     */
    public function syncAllowedFolders(DriveConnection $connection, User $actor): array
    {
        if ($connection->status === 'paused') {
            return ['indexed' => 0, 'updated' => 0, 'unavailable' => 0, 'message' => 'Sincronização pausada pelo proprietário.'];
        }

        if ($connection->status === 'demo_local' || !$this->hasOAuthCredentialsConfigured()) {
            $count = MediaAsset::where('drive_connection_id', $connection->id)->where('availability_status', 'available')->count();
            $connection->update([
                'last_sync_at' => now(),
                'last_sync_status' => 'demo_ok',
                'last_error' => null,
            ]);

            $this->audit->log('drive.sync_demo', 'drive_admin', 'sync', $connection, null, ['available_assets' => $count], null, null, $actor);

            return [
                'indexed' => $count,
                'updated' => 0,
                'unavailable' => 0,
                'message' => "Verificação concluída em modo de demonstração local ({$count} arquivos de teste disponíveis). Configure as credenciais OAuth no servidor para conectar pastas reais.",
            ];
        }

        if ($connection->status !== 'connected' || !$connection->access_token_encrypted) {
            return ['indexed' => 0, 'updated' => 0, 'unavailable' => 0, 'message' => 'Conexão Google Drive desconectada.'];
        }

        $token = Crypt::decryptString($connection->access_token_encrypted);
        $folders = $connection->folders()->where('active', true)->get();
        $indexed = 0;
        $updated = 0;
        $unavailable = 0;

        foreach ($folders as $folder) {
            $seenIds = [];
            $pageToken = null;

            do {
                $resp = Http::withToken($token)->get('https://www.googleapis.com/drive/v3/files', array_filter([
                    'q' => "'{$folder->drive_folder_id}' in parents and trashed = false",
                    'fields' => 'nextPageToken, files(id, name, mimeType, size, modifiedTime, md5Checksum, headRevisionId)',
                    'pageSize' => 100,
                    'pageToken' => $pageToken,
                    'supportsAllDrives' => 'true',
                    'includeItemsFromAllDrives' => 'true',
                ]));

                if (!$resp->successful()) {
                    $connection->update([
                        'last_sync_status' => 'error',
                        'last_error' => 'Erro API Drive na pasta ' . $folder->name . ': ' . $resp->status(),
                    ]);

                    return ['indexed' => $indexed, 'updated' => $updated, 'unavailable' => $unavailable, 'message' => 'Falha ao consultar API do Google Drive.'];
                }

                $payload = $resp->json();
                foreach ($payload['files'] ?? [] as $file) {
                    $seenIds[] = $file['id'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $asset = MediaAsset::where('drive_connection_id', $connection->id)
                        ->where('drive_file_id', $file['id'])
                        ->first();

                    if ($asset) {
                        $changed = $asset->original_name !== $file['name']
                            || ($file['md5Checksum'] ?? null) !== $asset->content_hash;

                        $asset->update([
                            'original_name' => $file['name'],
                            'mime_type' => $file['mimeType'] ?? $asset->mime_type,
                            'extension' => $ext ?: $asset->extension,
                            'file_size' => $file['size'] ?? $asset->file_size,
                            'content_hash' => $file['md5Checksum'] ?? $asset->content_hash,
                            'drive_modified_at' => $file['modifiedTime'] ?? now(),
                            'availability_status' => 'available',
                        ]);

                        if ($changed) {
                            $updated++;
                        }
                    } else {
                        $extractedCode = $this->extractReferenceCodeFromFilename($file['name']);
                        MediaAsset::create([
                            'company_id' => $connection->company_id,
                            'drive_connection_id' => $connection->id,
                            'drive_allowed_folder_id' => $folder->id,
                            'drive_file_id' => $file['id'],
                            'original_name' => $file['name'],
                            'mime_type' => $file['mimeType'] ?? null,
                            'extension' => $ext,
                            'file_size' => $file['size'] ?? null,
                            'category' => $folder->category,
                            'reference_code' => $extractedCode,
                            'normalized_code' => $extractedCode ? ReferenceResolverService::normalizeCode($extractedCode) : null,
                            'customer_id' => $folder->scope_type === 'customer' ? $folder->scope_id : null,
                            'project_id' => $folder->scope_type === 'project' ? $folder->scope_id : null,
                            'content_hash' => $file['md5Checksum'] ?? null,
                            'drive_modified_at' => $file['modifiedTime'] ?? now(),
                            'availability_status' => 'available',
                        ]);
                        $indexed++;
                    }
                }

                $pageToken = $payload['nextPageToken'] ?? null;
            } while ($pageToken);

            // Itens que saíram da pasta permitida ou perderam acesso ficam marcados como unavailable
            $missingQuery = MediaAsset::where('drive_allowed_folder_id', $folder->id)
                ->where('availability_status', 'available');
            if (!empty($seenIds)) {
                $missingQuery->whereNotIn('drive_file_id', $seenIds);
            }
            $unavailable += $missingQuery->update(['availability_status' => 'unavailable']);

            $folder->update(['last_indexed_at' => now()]);
        }

        $connection->update([
            'last_sync_at' => now(),
            'last_sync_status' => 'ok',
            'last_error' => null,
        ]);

        $this->audit->log('drive.synced', 'drive_admin', 'sync', $connection, null, compact('indexed', 'updated', 'unavailable'), null, null, $actor);

        return [
            'indexed' => $indexed,
            'updated' => $updated,
            'unavailable' => $unavailable,
            'message' => "Sincronização concluída: {$indexed} novos, {$updated} atualizados, {$unavailable} indisponíveis.",
        ];
    }

    /**
     * Simula atualização de arquivo pelo ID estável (Seção 108.3 e Teste 4 da Seção 111):
     * mantém vínculo ao renomear, registra nova revisão sem alterar versões congeladas/aprovadas.
     */
    public function handleFileRevisionUpdate(MediaAsset $asset, string $newName, string $newRevision, ?string $newHash = null): MediaAssetVersion
    {
        $asset->update([
            'original_name' => $newName,
            'revision' => $newRevision,
            'content_hash' => $newHash ?: hash('sha256', $newName . $newRevision . now()),
            'drive_modified_at' => now(),
        ]);

        return MediaAssetVersion::create([
            'media_asset_id' => $asset->id,
            'version_label' => $newRevision,
            'original_name' => $newName,
            'content_hash' => $asset->content_hash,
            'is_approved_for_production' => false,
            'notes' => 'Nova revisão detectada no acervo; versões já aprovadas permanecem imutáveis.',
        ]);
    }

    private function extractReferenceCodeFromFilename(string $filename): ?string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        if (preg_match('/^([0-9]*[A-Za-z]+[-_]?\d+[A-Za-z0-9]*)/', $base, $m)) {
            return strtoupper($m[1]);
        }

        return null;
    }
}
