<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /** True jika request datang dari Management Area (/admin/...). */
    protected function isAdmin(): bool
    {
        return request()->is('admin/*');
    }

    /**
     * Simpan file upload ke public/storage dan kembalikan nama filenya.
     * Mengembalikan null jika tidak ada file yang diunggah.
     */
    protected function storeUpload(Request $request, string $field): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $name = time() . '-' . bin2hex(random_bytes(3)) . '.' . $file->extension();
        $file->move(public_path('storage'), $name);

        return $name;
    }

    /** Hapus file upload lama (file contoh dari seeder tidak disentuh). */
    protected function deleteUpload(?string $file): void
    {
        if ($file && ! str_starts_with($file, 'seed/') && is_file(public_path('storage/' . $file))) {
            @unlink(public_path('storage/' . $file));
        }
    }
}
