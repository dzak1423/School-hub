<?php

namespace App\Models\Concerns;

/**
 * Menyediakan $model->image_url.
 * - File contoh dari seeder disimpan di public/images/seed (nilai diawali "seed/").
 * - File yang diunggah lewat form admin disimpan di public/storage.
 */
trait HasImageUrl
{
    /** Nama kolom gambar. Model dapat menimpa method ini (contoh: Teacher memakai "photo"). */
    protected function imageColumn(): string
    {
        return 'image';
    }

    public function getImageUrlAttribute(): ?string
    {
        $file = $this->{$this->imageColumn()};

        if (! $file) {
            return null;
        }

        return str_starts_with($file, 'seed/')
            ? asset('images/' . $file)
            : asset('storage/' . $file);
    }
}
