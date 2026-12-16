<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Deletes uploaded files from the public disk.
 *
 * A value in the database can be a path on the public disk (`products/foo.jpg`)
 * or a full URL coming from seeded data, so only real paths are touched.
 */
class StoredFiles
{
    public static function isStoredPath(?string $path): bool
    {
        $path = trim((string) $path);

        return $path !== '' && preg_match('#^(https?:)?//#i', $path) !== 1;
    }

    /**
     * @param  string|array<int, string|null>|null  $paths
     */
    public static function delete(string|array|null $paths): void
    {
        foreach ((array) $paths as $path) {
            if (self::isStoredPath($path)) {
                Storage::disk('public')->delete(ltrim(trim((string) $path), '/'));
            }
        }
    }
}
