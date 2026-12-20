<?php

namespace Tests\Feature;

use App\Services\Photos\CloudinaryPhotoStorage;
use App\Services\Photos\PhotoStorage;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class PhotoStorageTest extends TestCase
{
    public function test_local_storage_returns_a_managed_path(): void
    {
        config(['umkm_photos.provider' => 'local']);
        Storage::fake('public');
        $photo = app(PhotoStorage::class)->upload(UploadedFile::fake()->create('test.png', 10, 'image/png'));
        $this->assertSame('local', $photo['storage_provider']);
        $this->assertStringStartsWith('umkm-images/', $photo['path']);
        Storage::disk('public')->assertExists($photo['path']);
    }

    public function test_cloudinary_returns_verified_metadata(): void
    {
        $api = Mockery::mock(UploadApi::class);
        $api->shouldReceive('upload')->once()->andReturnUsing(function ($file, $options) {
            $id = $options['public_id'];
            $this->assertFalse($options['overwrite']);
            $this->assertSame('dermora/umkm', $options['asset_folder']);
            $this->assertArrayNotHasKey('use_asset_folder_as_public_id_prefix', $options);
            $this->assertMatchesRegularExpression('~^dermora/umkm/[a-f0-9-]{36}$~', $id);

            return new ApiResponse([
                'public_id' => $id,
                'secure_url' => "https://res.cloudinary.com/test/image/upload/v1/$id.jpg",
            ], []);
        });
        $photo = (new CloudinaryPhotoStorage($api, 'test'))->upload(UploadedFile::fake()->create('test.jpg'));
        $this->assertSame('cloudinary', $photo['storage_provider']);
        $this->assertNull($photo['path']);
        $this->assertStringContainsString($photo['public_id'], $photo['secure_url']);
    }

    public function test_insecure_url_is_rejected(): void
    {
        $api = Mockery::mock(UploadApi::class);
        $api->shouldReceive('upload')->once()->andReturnUsing(fn ($file, $options) => new ApiResponse([
            'public_id' => $options['public_id'],
            'secure_url' => "http://res.cloudinary.com/test/image/upload/{$options['public_id']}.jpg",
        ], []));
        $this->expectExceptionMessage('Respons Cloudinary tidak valid');
        (new CloudinaryPhotoStorage($api, 'test'))->upload(UploadedFile::fake()->create('test.jpg'));
    }

    public function test_provider_error_does_not_expose_diagnostics(): void
    {
        $api = Mockery::mock(UploadApi::class);
        $api->shouldReceive('upload')->once()->andThrow(new RuntimeException('internal details'));
        $this->expectExceptionMessage('Unggahan Cloudinary gagal');
        (new CloudinaryPhotoStorage($api, 'test'))->upload(UploadedFile::fake()->create('test.jpg'));
    }

    public function test_cloudinary_requires_valid_configuration(): void
    {
        config(['umkm_photos.provider' => 'cloudinary', 'umkm_photos.timeout' => 0]);
        $this->expectExceptionMessage('Konfigurasi Cloudinary belum valid');
        app(PhotoStorage::class);
    }
}
