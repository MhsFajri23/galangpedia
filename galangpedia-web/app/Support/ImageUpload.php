<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Simpan gambar unggahan admin ke public/<dir>. Hanya file di folder uploads yang boleh dihapus otomatis. */
class ImageUpload
{
    public static function store(UploadedFile $file, string $dir, string $label): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $ext = in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true) ? $ext : 'png';
        $name = (Str::slug($label) ?: 'img') . '-' . Str::lower(Str::random(6)) . '.' . $ext;

        $file->move(public_path($dir), $name);

        return $dir . '/' . $name;
    }

    /** Hapus file hanya jika benar-benar berada di folder unggahan (gambar bawaan seed tidak pernah disentuh). */
    public static function deleteUploaded(?string $path, string $dir): void
    {
        if (! $path || str_contains($path, '..') || ! str_starts_with($path, $dir . '/')) {
            return;
        }

        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
