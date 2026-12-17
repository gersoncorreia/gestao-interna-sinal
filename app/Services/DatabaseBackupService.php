<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use RuntimeException;

class DatabaseBackupService
{
    public function backupDirectory(): string
    {
        $dir = storage_path('app/backups');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * Gera backup compactado (.sql.gz ou .sql) via PDO puro (funciona em WampServer e HostGator sem exigir mysqldump)
     * e aplica rotação automática mantendo apenas os últimos $keep arquivos.
     *
     * @return array{filename: string, path: string, size_bytes: int, pruned: int, driver: string}
     */
    public function createBackup(int $keep = 14): array
    {
        $dir = $this->backupDirectory();
        $connectionName = config('database.default');
        $driver = (string) config("database.connections.{$connectionName}.driver");
        $timestamp = now()->format('Y-m-d_H-i-s');
        $useGzip = function_exists('gzopen');

        if ($driver === 'sqlite') {
            $dbPath = (string) config("database.connections.{$connectionName}.database");
            $sqlContent = "-- SINAL SQLite Backup ({$timestamp})\n";
            if ($dbPath !== ':memory:' && File::exists($dbPath)) {
                $sqlContent .= "-- Source: {$dbPath}\n";
            }
            $sqlContent .= $this->exportSqliteAsSql();
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            $sqlContent = $this->exportMysqlAsSql($timestamp);
        } else {
            throw new RuntimeException("Driver de banco de dados não suportado para backup automático: {$driver}");
        }

        $filename = $useGzip
            ? "backup-{$timestamp}.sql.gz"
            : "backup-{$timestamp}.sql";
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        if ($useGzip) {
            $gz = gzopen($fullPath, 'wb9');
            if ($gz === false) {
                throw new RuntimeException("Não foi possível criar arquivo de backup compactado em {$fullPath}");
            }
            gzwrite($gz, $sqlContent);
            gzclose($gz);
        } else {
            File::put($fullPath, $sqlContent);
        }

        $pruned = $this->pruneOldBackups(max(1, $keep));

        return [
            'filename' => $filename,
            'path' => $fullPath,
            'size_bytes' => (int) File::size($fullPath),
            'pruned' => $pruned,
            'driver' => $driver,
        ];
    }

    /**
     * Lista backups ordenados do mais recente para o mais antigo.
     *
     * @return array<int, array{filename: string, size_bytes: int, modified_at: string}>
     */
    public function listBackups(): array
    {
        $dir = $this->backupDirectory();
        $files = collect(File::files($dir))
            ->filter(fn ($file) => (bool) preg_match('/^backup-[\d_-]+\.sql(\.gz)?$/', $file->getFilename()))
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values();

        return $files->map(fn ($file) => [
            'filename' => $file->getFilename(),
            'size_bytes' => $file->getSize(),
            'modified_at' => date('Y-m-d H:i:s', $file->getMTime()),
        ])->all();
    }

    public function pruneOldBackups(int $keep = 14): int
    {
        $dir = $this->backupDirectory();
        $files = collect(File::files($dir))
            ->filter(fn ($file) => (bool) preg_match('/^backup-[\d_-]+\.sql(\.gz)?$/', $file->getFilename()))
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values();

        $pruned = 0;
        foreach ($files->slice($keep) as $oldFile) {
            if (File::delete($oldFile->getPathname())) {
                $pruned++;
            }
        }

        return $pruned;
    }

    private function exportMysqlAsSql(string $timestamp): string
    {
        $pdo = DB::connection()->getPdo();
        $dbName = (string) DB::connection()->getDatabaseName();

        $lines = [
            '-- ============================================================',
            "-- SINAL Gestão Interna — Backup Automático MySQL ({$timestamp})",
            "-- Database: {$dbName}",
            '-- ============================================================',
            'SET NAMES utf8mb4;',
            'SET FOREIGN_KEY_CHECKS=0;',
            '',
        ];

        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $safeTable = str_replace('`', '``', (string) $table);
            $createRow = $pdo->query("SHOW CREATE TABLE `{$safeTable}`")->fetch(PDO::FETCH_NUM);
            if (! $createRow || ! isset($createRow[1])) {
                continue;
            }

            $lines[] = "-- Estrutura da tabela `{$safeTable}`";
            $lines[] = "DROP TABLE IF EXISTS `{$safeTable}`;";
            $lines[] = $createRow[1] . ';';
            $lines[] = '';

            $stmt = $pdo->query("SELECT * FROM `{$safeTable}`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                continue;
            }

            $columns = array_map(
                fn (string $col) => '`' . str_replace('`', '``', $col) . '`',
                array_keys($rows[0])
            );
            $colList = implode(', ', $columns);

            foreach (array_chunk($rows, 100) as $chunk) {
                $valuesSql = [];
                foreach ($chunk as $row) {
                    $vals = [];
                    foreach ($row as $value) {
                        if ($value === null) {
                            $vals[] = 'NULL';
                        } elseif (is_int($value) || is_float($value)) {
                            $vals[] = (string) $value;
                        } else {
                            $vals[] = $pdo->quote((string) $value);
                        }
                    }
                    $valuesSql[] = '(' . implode(', ', $vals) . ')';
                }
                $lines[] = "INSERT INTO `{$safeTable}` ({$colList}) VALUES\n" . implode(",\n", $valuesSql) . ';';
            }

            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';

        return implode("\n", $lines) . "\n";
    }

    private function exportSqliteAsSql(): string
    {
        $pdo = DB::connection()->getPdo();
        $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")
            ->fetchAll(PDO::FETCH_ASSOC);

        $lines = ['PRAGMA foreign_keys=OFF;', 'BEGIN TRANSACTION;'];

        foreach ($tables as $tableInfo) {
            $table = (string) $tableInfo['name'];
            $createSql = (string) $tableInfo['sql'];
            $lines[] = "DROP TABLE IF EXISTS \"{$table}\";";
            $lines[] = $createSql . ';';

            $rows = $pdo->query("SELECT * FROM \"{$table}\"")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = implode(', ', array_map(fn ($c) => "\"{$c}\"", array_keys($row)));
                $vals = implode(', ', array_map(
                    fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v),
                    array_values($row)
                ));
                $lines[] = "INSERT INTO \"{$table}\" ({$cols}) VALUES ({$vals});";
            }
        }

        $lines[] = 'COMMIT;';
        $lines[] = 'PRAGMA foreign_keys=ON;';

        return implode("\n", $lines) . "\n";
    }
}
