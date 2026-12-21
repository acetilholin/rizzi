<?php

namespace App\Helpers;

class AssetHelper
{
    /**
     * Cache-busting version for a public asset (its last modification time).
     * Never throws: the public folder can differ from public_path() on the server.
     */
    public static function version($path)
    {
        $roots = array_filter([
            public_path(),
            $_SERVER['DOCUMENT_ROOT'] ?? null,
        ]);

        foreach ($roots as $root) {
            $mtime = @filemtime(rtrim($root, '/\\') . '/' . ltrim($path, '/'));
            if ($mtime) {
                return $mtime;
            }
        }

        return date('Ymd');
    }
}
