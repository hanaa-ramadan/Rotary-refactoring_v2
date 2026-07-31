<?php

declare(strict_types=1);

namespace App\Services\Backup;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;

class LocalBackupService
{
    public function __construct(
        private readonly string $backupName = 'dental_backup',
    ) {}

    /**
     * Create a complete backup zip containing database and storage files.
     *
     * @return array{path: string, size: int, created_at: string}
     */
    public function createBackup(): array
    {
        $databasePath = $this->getDatabasePath();
        $storagePath = $this->getStoragePath();
        $timestamp = now()->format('Ymd_His');

        $zipPath = sys_get_temp_dir().DIRECTORY_SEPARATOR."{$this->backupName}_{$timestamp}.zip";

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if (File::exists($databasePath)) {
            $zip->addFile($databasePath, 'database.sqlite');
        }

        if (File::isDirectory($storagePath)) {
            $this->addDirectoryToZip($zip, $storagePath, 'storage');
        }

        $zip->close();

        return [
            'path' => $zipPath,
            'size' => File::size($zipPath),
            'created_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Get the SQLite database file path.
     */
    public function getDatabasePath(): string
    {
        $databasePath = config('database.connections.sqlite.database');

        if (empty($databasePath)) {
            $databasePath = database_path('database.sqlite');
        }

        return $databasePath;
    }

    /**
     * Get the local storage path for X-rays and attachments.
     */
    public function getStoragePath(): string
    {
        $storageDisk = config('filesystems.disks.xrays');
        $storageRoot = $storageDisk['root'] ?? storage_path('app');

        return $storageRoot;
    }

    /**
     * Recursively add a directory to the zip archive.
     */
    private function addDirectoryToZip(ZipArchive $zip, string $path, string $localPath): void
    {
        $files = File::allFiles($path);

        foreach ($files as $file) {
            $relativePath = $file->getPathname();
            $relativePath = str_replace($path.DIRECTORY_SEPARATOR, '', $relativePath);
            $zip->addFile($file->getRealPath(), $localPath.'/'.$relativePath);
        }
    }
}