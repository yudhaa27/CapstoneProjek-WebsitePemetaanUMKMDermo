<?php

namespace App\Services\Photos;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class LocalPhotoStorage implements PhotoStorage
{
    public function upload(UploadedFile $file): array
    {
        $path = Storage::disk('public')->putFile('umkm-images', $file);
        if (! $path) {
            throw new RuntimeException('Foto lokal gagal disimpan.');
        }

        return ['storage_provider' => 'local', 'path' => $path, 'public_id' => null, 'secure_url' => null];
    }
}
