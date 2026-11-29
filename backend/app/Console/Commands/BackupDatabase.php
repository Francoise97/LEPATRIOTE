<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--keep=14 : Nombre de sauvegardes à conserver}';

    protected $description = 'Sauvegarde la base de données dans storage/app/backups';

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $driver = config('database.default');

        if ($driver === 'sqlite') {
            return $this->backupSqlite($dir);
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            return $this->backupMysql($dir);
        }

        $this->warn("Pilote « {$driver} » non pris en charge par cette commande.");

        return self::SUCCESS;
    }

    private function backupSqlite(string $dir): int
    {
        $source = database_path('database.sqlite');

        if (! File::exists($source)) {
            $this->error('Base SQLite introuvable : '.$source);

            return self::FAILURE;
        }

        $target = $dir.'/database-'.now()->format('Ymd-His').'.sqlite';
        File::copy($source, $target);

        $this->prune($dir, 'sqlite');
        $this->info('Sauvegarde créée : '.$target);

        return self::SUCCESS;
    }

    private function backupMysql(string $dir): int
    {
        $db = config('database.connections.mysql');
        $mysqldump = $this->findMysqldump();

        if (! $mysqldump) {
            $this->error('mysqldump introuvable dans le PATH — installez le client MySQL ou ajoutez-le au PATH.');

            return self::FAILURE;
        }

        $target = $dir.'/database-'.now()->format('Ymd-His').'.sql';

        $cnf = $dir.'/.my-'.bin2hex(random_bytes(6)).'.cnf';
        file_put_contents($cnf, "[client]\nuser=".($db['username'] ?? 'root')."\npassword=".($db['password'] ?? '')."\n");

        $command = [
            $mysqldump,
            '--defaults-extra-file='.$cnf,
            '--host='.($db['host'] ?? '127.0.0.1'),
            '--port='.($db['port'] ?? 3306),
            '--protocol=TCP',
            '--single-transaction',
            '--routines',
            '--triggers',
            ($db['database'] ?? ''),
        ];

        $descriptors = [
            1 => ['file', $target, 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = proc_open($command, $descriptors, $pipes);

        if (! is_resource($process)) {
            File::delete($cnf);
            $this->error('Impossible de lancer mysqldump.');

            return self::FAILURE;
        }

        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        File::delete($cnf);

        if ($exitCode !== 0 || ! File::exists($target) || File::size($target) === 0) {
            File::delete($target);
            $this->error('mysqldump a échoué : '.trim((string) $stderr));

            return self::FAILURE;
        }

        $this->prune($dir, 'sql');
        $this->info('Sauvegarde créée : '.$target);

        return self::SUCCESS;
    }

    private function findMysqldump(): ?string
    {
        $candidates = [
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ];

        foreach ($candidates as $candidate) {
            if ($candidate === 'mysqldump') {
                exec('mysqldump --version 2>NUL', $out, $code);
                if ($code === 0) {
                    return 'mysqldump';
                }
                continue;
            }
            if (File::exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function prune(string $dir, string $extension): void
    {
        $keep = max(1, (int) $this->option('keep'));
        $suffix = '.'.$extension;

        $files = collect(File::files($dir))
            ->filter(fn ($file) => str_starts_with($file->getFilename(), 'database-') && str_ends_with($file->getFilename(), $suffix))
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values();

        $files->slice($keep)->each(fn ($file) => File::delete($file->getPathname()));

        $this->info($files->count().' sauvegarde(s) conservée(s)');
    }
}
