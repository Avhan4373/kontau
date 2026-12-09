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

if (! function_exists('setting')) {
    /** Ambil nilai pengaturan situs (tabel settings). */
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('media_v')) {
    /**
     * URL gambar hasil unggahan (disk public) atau aset statis di public/.
     * Filament FileUpload menyimpan ke storage/app/public, jadi URL-nya /storage/...
     */
    function media_v(?string $path, string $fallback = ''): string
    {
        $path = ltrim((string) $path, '/');

        if ($path === '') {
            return asset_v(ltrim($fallback, '/'));
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        if ($disk->exists($path)) {
            return '/storage/' . $path . '?v=' . $disk->lastModified($path);
        }

        return asset_v($path);
    }
}
