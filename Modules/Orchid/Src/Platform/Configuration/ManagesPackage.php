<?php

namespace Orchid\Platform\Configuration;

use Composer\InstalledVersions;

trait ManagesPackage
{
    protected static string $composerPackage = 'orchid/platform';

    /**
     * Get the version number of the application.
     */
    public static function version(): string
    {
        try {
            return InstalledVersions::getVersion(static::$composerPackage) ?? 'dev-local';
        } catch (\OutOfBoundsException) {
            return 'dev-local';
        }
    }

    /**
     * The real path to the package files.
     */
    public static function path(string $path = ''): string
    {
        static $basePath;

        if ($basePath === null) {
            try {
                $installed = InstalledVersions::getInstallPath(static::$composerPackage);
                $basePath = $installed !== null ? realpath($installed) : false;
            } catch (\OutOfBoundsException) {
                $basePath = false;
            }

            if ($basePath === false || $basePath === '') {
                $basePath = dirname(__DIR__, 3);
            }
        }

        $fullPath = $basePath.($path ? DIRECTORY_SEPARATOR.$path : $path);

        $resolved = realpath($fullPath);

        return $resolved !== false ? $resolved : $fullPath;
    }
}
