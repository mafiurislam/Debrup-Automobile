<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;

class ComposerHooks
{
    /**
     * Rebuild Laravel's package manifest in-process without spawning a subprocess (proc_open safe).
     */
    public static function discoverPackages(Event $event): void
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        require_once $vendorDir . '/autoload.php';

        $basePath = dirname($vendorDir);
        $cacheDir = $basePath . '/bootstrap/cache';

        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }

        $manifest = new PackageManifest(
            new Filesystem(),
            $basePath,
            $cacheDir . '/packages.php'
        );

        $manifest->build();
        $discovered = is_file($cacheDir . '/packages.php') ? (array) require $cacheDir . '/packages.php' : [];

        $event->getIO()->write('<info>Discovered ' . count($discovered) . ' Laravel packages in-process.</info>');
    }

    /**
     * Ensure .env exists from .env.example without spawning a subprocess.
     */
    public static function ensureEnvFile(Event $event): void
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        $basePath = dirname($vendorDir);
        $envPath = $basePath . '/.env';
        $examplePath = $basePath . '/.env.example';

        if (! is_file($envPath) && is_file($examplePath)) {
            @copy($examplePath, $envPath);
        }
    }
}
