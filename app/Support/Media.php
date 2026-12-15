<?php

namespace App\Support;

/**
 * Builds a usable image URL for a value stored in the database.
 *
 * Uploaded images are stored as a path relative to the public disk
 * (`products/foo.jpg`), but seeded or externally hosted images can be a full
 * URL. Prefixing a full URL with `asset('storage/')` produced links such as
 * `/storage/https://example.com/x.png`, which never resolve, so both shapes are
 * handled here.
 */
class Media
{
    public static function url(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $path) === 1) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
