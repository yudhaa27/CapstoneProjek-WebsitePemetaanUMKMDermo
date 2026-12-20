<?php

namespace App\Services\Photos;

use Cloudinary\Api\Admin\AdminApi;
use Cloudinary\Api\Exception\NotFound;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

final class CloudinaryPhotoStorage implements PhotoStorage
{
    private const ASSET_FOLDER = 'dermora/umkm';

    public function __construct(private UploadApi $api, private string $cloudName, private ?AdminApi $admin = null) {}

    public static function configured(): self
    {
        $cloud = config('umkm_photos.cloud');
        $timeout = filter_var(config('umkm_photos.timeout'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 120],
        ]);
        if (! $timeout || collect($cloud)->contains(fn ($value) => ! is_string($value) || trim($value) === '')) {
            throw new RuntimeException('Konfigurasi Cloudinary belum valid.');
        }

        $options = [
            'cloud' => $cloud,
            'api' => ['timeout' => $timeout, 'upload_timeout' => $timeout, 'connection_timeout' => min(5, $timeout)],
        ];

        return new self(new UploadApi($options), $cloud['cloud_name'], new AdminApi($options));
    }

    public function migrateLocalFile(string $file, string $id, string $owner): array
    {
        try {
            try {
                $this->migrationAsset($id);
            } catch (NotFound) {
                $this->api->upload($file, [
                    'public_id' => $id,
                    'asset_folder' => self::ASSET_FOLDER,
                    'resource_type' => 'image',
                    'overwrite' => false,
                    'context' => ['dermora_migration' => $owner],
                ]);
            }

            $asset = $this->migrationAsset($id);
            $url = $asset['secure_url'] ?? null;
            $marker = $asset['context']['custom']['dermora_migration'] ?? null;
            if (($asset['public_id'] ?? null) !== $id || ! is_string($marker) || ! hash_equals($owner, $marker)
                || ! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)
                || ! str_starts_with($url, "https://res.cloudinary.com/{$this->cloudName}/image/upload/")
                || ! str_contains(parse_url($url, PHP_URL_PATH) ?? '', "/$id.")) {
                throw new RuntimeException('Asset ownership or URL could not be verified.');
            }

            $response = Http::withoutRedirecting()->connectTimeout(5)->timeout(15)->head($url);
            if (! $response->ok() || ! str_starts_with(strtolower($response->header('Content-Type') ?? ''), 'image/')) {
                throw new RuntimeException('Image delivery could not be verified.');
            }
        } catch (Throwable $error) {
            Log::warning('Cloudinary migration asset requires reconciliation.', [
                'public_id' => $id, 'error' => $error::class,
            ]);
            throw new RuntimeException("Migrasi Cloudinary gagal. Periksa aset $id.");
        }

        return ['storage_provider' => 'cloudinary', 'path' => null, 'public_id' => $id, 'secure_url' => $url];
    }

    private function migrationAsset(string $id): \Cloudinary\Api\ApiResponse
    {
        return $this->admin->asset($id, ['resource_type' => 'image', 'type' => 'upload', 'context' => true]);
    }

    public function upload(UploadedFile $file): array
    {
        $id = 'dermora/umkm/'.Str::uuid();
        try {
            $result = $this->api->upload($file->getPathname(), [
                'public_id' => $id,
                'asset_folder' => self::ASSET_FOLDER,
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
