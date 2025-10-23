<?php

declare(strict_types=1);

namespace Wrongheaven\DbMigrator;

use Exception;
use PDO;
use Wrongheaven\PhpUtils\Filepath;

class DbMigrator
{
    protected PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function migrate(string $migrationDir) {
        if (!is_dir($migrationDir)) {
            throw new DbMigratorException("$migrationDir does not exist or is not a directory.");
        }

        register_shutdown_function(fn() => closedir());
        if (opendir($migrationDir) === false) {
            throw new DbMigratorException("$migrationDir could not be opened.");
        }

        foreach (scandir($migrationDir) as $file) {
            if (is_dir(Filepath::join($migrationDir, $file))) {
                continue;
            }

            $filePath = Filepath::join($migrationDir, $file);
            $fileContents = file_get_contents($filePath);
            if ($fileContents === false) {
                throw new DbMigratorException("Could not open $filePath.");
            }

            $this->pdo->exec($fileContents);
        }
    }
}

class DbMigratorException extends Exception
{
}
