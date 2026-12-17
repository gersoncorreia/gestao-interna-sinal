<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;
use Throwable;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'db:backup {--keep=14 : Quantidade máxima de arquivos de backup a manter}';

    protected $description = 'Gera backup compactado do banco de dados com rotação automática de arquivos antigos';

    public function handle(DatabaseBackupService $backupService): int
    {
        $keep = max(1, (int) $this->option('keep'));
        $startedAt = microtime(true);

        try {
            $result = $backupService->createBackup($keep);
            $elapsedMs = (int) round((microtime(true) - $startedAt) * 1000);
            $sizeKb = number_format($result['size_bytes'] / 1024, 1, ',', '.');

            $this->info("Backup concluído com sucesso em {$elapsedMs}ms!");
            $this->line("Arquivo: {$result['filename']} ({$sizeKb} KB)");
            $this->line("Destino: {$result['path']}");
            if ($result['pruned'] > 0) {
                $this->line("Rotação: {$result['pruned']} backup(s) antigo(s) removido(s).");
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Falha ao gerar backup do banco de dados: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
