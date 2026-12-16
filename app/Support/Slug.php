<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Builds slugs that are unique inside a table.
 *
 * The slug is generated from the name; when that slug is already taken a
 * number is appended (`shoes`, `shoes-2`, `shoes-3`) so saving never fails
 * on a duplicate. A slug typed by hand is left alone.
 */
class Slug
{
    public static function unique(string $table, string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $suffix = 1;

        while (self::taken($table, $slug, $ignoreId)) {
            $suffix++;
            $slug = $base . '-' . $suffix;
        }

        return $slug;
    }

    /**
     * Whether a stored slug is the one generated from this name
     * (`name` or `name-2`), as opposed to one typed by hand.
     */
    public static function isGenerated(?string $slug, ?string $name): bool
    {
        $base = Str::slug((string) $name);

        if ($base === '') {
            return false;
        }

        return $slug === $base || preg_match('/^' . preg_quote($base, '/') . '-\d+$/', (string) $slug) === 1;
    }

    private static function taken(string $table, string $slug, ?int $ignoreId): bool
    {
        $query = DB::table($table)->where('slug', $slug);

        if ($ignoreId !== null) {
            $query->where('id', '<>', $ignoreId);
        }

        return $query->exists();
    }
}
