<?php

namespace App\Console\Commands;

use App\Services\ActivityLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    /** Stop well before a backup could fill the disk and take the site down. */
    private const MIN_FREE_BYTES = 500 * 1024 * 1024;

    protected $signature = 'app:backup-database {--keep=7 : How many backups to keep}';

    protected $description = 'Save a compressed copy of the database to storage/app/backups';

    public function handle(): int
    {
        $directory = storage_path('app/backups');
        $sql = $directory.'/database-'.now()->format('Y-m-d-His').'.sql';

        try {
            File::ensureDirectoryExists($directory, 0700);

            if (disk_free_space($directory) < self::MIN_FREE_BYTES) {
                throw new RuntimeException('Less than 500 MB of disk space is left.');
            }

            // Created first so the dump is never readable by other users.
            touch($sql);
            chmod($sql, 0600);

            $this->dump($sql);
            $this->compress($sql);
        } catch (\Throwable $e) {
            File::delete([$sql, $sql.'.gz']);
            report($e);
            rescue(fn () => ActivityLogger::log('system.backup_failed', 'Database backup failed: '.$e->getMessage()));
            $this->error('Backup failed: '.$e->getMessage());

            return self::FAILURE;
        }

        File::delete($sql);
        $this->prune($directory, max(1, (int) $this->option('keep')));
        $this->info('Saved '.$sql.'.gz');

        return self::SUCCESS;
    }

    private function dump(string $path): void
    {
        $config = DB::connection()->getConfig();

        if (! in_array($config['driver'], ['mysql', 'mariadb'], true)) {
            throw new RuntimeException("Only MySQL and MariaDB can be backed up, not {$config['driver']}.");
        }

        $finder = new ExecutableFinder;
        $binary = $finder->find('mysqldump', null, ['/usr/bin', '/usr/local/bin'])
            ?? $finder->find('mariadb-dump', null, ['/usr/bin', '/usr/local/bin'])
            ?? throw new RuntimeException('mysqldump is not installed on this server.');

        $command = [
            $binary,
            '--single-transaction',
            '--quick',
            '--no-tablespaces',
            '--default-character-set=utf8mb4',
            '--user='.$config['username'],
            '--result-file='.$path,
        ];

        if (filled($config['unix_socket'] ?? null)) {
            $command[] = '--socket='.$config['unix_socket'];
        } else {
            $command[] = '--host='.$config['host'];
            $command[] = '--port='.$config['port'];
        }

        $command[] = $config['database'];

        // Passed through the environment so it never shows in the process list.
        $process = new Process($command, null, ['MYSQL_PWD' => (string) $config['password']], null, 1800);

        if ($process->run() !== 0) {
            throw new RuntimeException(trim($process->getErrorOutput()) ?: 'mysqldump failed.');
        }

        if (! str_contains((string) file_get_contents($path, false, null, max(0, filesize($path) - 200)), 'Dump completed')) {
            throw new RuntimeException('The dump is incomplete.');
        }
    }

    private function compress(string $path): void
    {
        touch($path.'.gz');
        chmod($path.'.gz', 0600);

        $in = fopen($path, 'rb');
        $out = gzopen($path.'.gz', 'wb6');

        while (! feof($in)) {
            $chunk = fread($in, 1024 * 1024);

            if ($chunk === false || gzwrite($out, $chunk) !== strlen($chunk)) {
                throw new RuntimeException('The backup could not be compressed.');
            }
        }

        fclose($in);

        if (! gzclose($out)) {
            throw new RuntimeException('The backup could not be compressed.');
        }
    }

    /** Names sort by date, so the oldest come first. */
    private function prune(string $directory, int $keep): void
    {
        $backups = File::glob($directory.'/database-*.sql.gz');
        sort($backups);

        File::delete(array_slice($backups, 0, -$keep));
    }
}
