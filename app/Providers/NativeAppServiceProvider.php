<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

class NativeAppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $appDataPath = env('NATIVEPHP_APP_DATA');

        if (blank($appDataPath)) {
            return;
        }

        $basePath = rtrim($appDataPath, DIRECTORY_SEPARATOR);
        $xrayPath = $basePath.DIRECTORY_SEPARATOR.'xrays';
        $exportPath = $basePath.DIRECTORY_SEPARATOR.'exports';
        $databasePath = $basePath.DIRECTORY_SEPARATOR.'database.sqlite';

        File::ensureDirectoryExists($appDataPath);
        File::ensureDirectoryExists($xrayPath);
        File::ensureDirectoryExists($exportPath);

        if (! File::exists($databasePath)) {
            File::put($databasePath, '');
        }

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', $databasePath);
        Config::set('filesystems.disks.xrays.root', $xrayPath);
        Config::set('filesystems.disks.exports.root', $exportPath);
    }
}
