<?php

if (! function_exists('asset_v')) {
    /**
     * Tautan aset root-relative dengan versi berdasarkan waktu ubah berkas.
     * Root-relative agar benar di host/port mana pun (lokal maupun demo).
     */
    function asset_v(string $path): string
    {
        $full = public_path($path);
        $version = is_file($full) ? filemtime($full) : null;

        return '/' . ltrim($path, '/') . ($version ? '?v=' . $version : '');
    }
}
