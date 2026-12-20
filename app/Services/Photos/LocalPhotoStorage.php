<?php

namespace App\Services\Photos;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class LocalPhotoStorage implements PhotoStorage
{
    public function upload(UploadedFile $file): array
    {
        $name = $file->hashName();
        $path = 'umkm-images/'.$name;
        try {
            if (Storage::disk('public')->putFileAs('umkm-images', $file, $name) === $path) {
                return ['storage_provider' => 'local', 'path' => $path, 'public_id' => null, 'secure_url' => null];
            }
        } catch (\Throwable) {
            // A failed write can still leave a partial file.
        }

        try {
            if (! $this->delete($path)) {
                Log::warning('Unable to remove unreferenced UMKM photo.', ['path' => $path]);
            }
        } catch (\Throwable) {
            Log::warning('UMKM photo cleanup deferred.', ['path' => $path]);
        }

        throw new RuntimeException('Foto lokal gagal disimpan.');
    }

    public function delete(string $identifier): bool
    {
        $disk = Storage::disk('public');

        return ! $disk->exists($identifier) || $disk->delete($identifier);
    }
}
