<?php

namespace App\Services\Photos;

use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class CloudinaryPhotoStorage implements PhotoStorage
{
    public function __construct(private UploadApi $api, private string $cloudName) {}

    public static function configured(): self
    {
        $cloud = config('umkm_photos.cloud');
        $timeout = filter_var(config('umkm_photos.timeout'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 120],
        ]);
        if (! $timeout || collect($cloud)->contains(fn ($value) => ! is_string($value) || trim($value) === '')) {
            throw new RuntimeException('Konfigurasi Cloudinary belum valid.');
        }

        return new self(new UploadApi([
            'cloud' => $cloud,
            'api' => ['timeout' => $timeout, 'upload_timeout' => $timeout, 'connection_timeout' => min(5, $timeout)],
        ]), $cloud['cloud_name']);
    }

    public function upload(UploadedFile $file): array
    {
        $id = 'dermora/umkm/'.Str::uuid();
        try {
            $result = $this->api->upload($file->getPathname(), [
                'public_id' => $id,
                'resource_type' => 'image',
                'overwrite' => false,
            ]);
        } catch (Throwable) {
            Log::warning('Cloudinary upload outcome requires reconciliation.', ['public_id' => $id]);
            throw new RuntimeException("Unggahan Cloudinary gagal. Periksa status aset $id.");
        }

        $url = $result['secure_url'] ?? null;
        if (($result['public_id'] ?? null) !== $id || ($result['existing'] ?? false)
            || ! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)
            || ! str_starts_with($url, "https://res.cloudinary.com/{$this->cloudName}/image/upload/")
            || ! str_contains($url, "/$id.")) {
            Log::warning('Cloudinary upload response requires reconciliation.', ['public_id' => $id]);
            throw new RuntimeException("Respons Cloudinary tidak valid. Periksa aset $id.");
        }

        return ['storage_provider' => 'cloudinary', 'path' => null, 'public_id' => $id, 'secure_url' => $url];
    }

    public function delete(string $identifier): bool
    {
        try {
            $response = $this->api->destroy($identifier, ['resource_type' => 'image', 'invalidate' => true]);

            return in_array($response['result'] ?? null, ['ok', 'not found'], true);
        } catch (Throwable) {
            return false;
        }
    }
}
