<?php

namespace Tests\Feature;

use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\Models\UmkmPhoto;
use App\Services\Photos\CloudinaryPhotoStorage;
use Cloudinary\Api\Admin\AdminApi;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Exception\NotFound;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudinaryPhotoMigrationTest extends TestCase
{
    public function test_dry_run_failure_recovery_and_idempotent_retry(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            $db = DB::selectOne('select current_database() as name, inet_server_port() as port');
            $this->assertStringStartsWith('photo_2e_', $db->name);
            $this->assertSame(55549, (int) $db->port);
        }
        $this->artisan('migrate')->assertSuccessful();
        $this->app->useStoragePath(storage_path('framework/testing/cloud-migration-'.bin2hex(random_bytes(8))));
        $disk = Storage::fake('public');
        config(['app.key' => 'fixture-migration-key', 'umkm_photos.provider' => 'local']);

        $path = 'umkm-images/migration.png';
        $business = Umkm::create([
            'category_id' => BusinessCategory::create(['name' => 'Fixture', 'slug' => 'migration-fixture'])->id,
            'name' => 'Fixture', 'slug' => 'migration-fixture', 'address' => 'Fixture',
            'business_scale' => 'mikro', 'sales_channel' => 'offline', 'photo_path' => $path,
        ]);
        $photo = $business->photos()->create(['path' => $path, 'is_primary' => true, 'sort_order' => 7]);
        $command = 'umkm:photos-migrate-cloudinary';
        $this->artisan($command)->expectsOutputToContain('File lokal hilang')->assertFailed();
        $disk->put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9x0AAAAASUVORK5CYII='));
        $this->artisan($command)->expectsOutputToContain('siap dimigrasi')->assertSuccessful();
        $this->assertSame('local', $photo->fresh()->storage_provider);
        $journal = storage_path('app/private/cloudinary-photo-migration.jsonl');
        $this->assertFileDoesNotExist($journal);

        $upload = \Mockery::mock(UploadApi::class);
        $admin = \Mockery::mock(AdminApi::class);
        $this->app->instance(CloudinaryPhotoStorage::class, new CloudinaryPhotoStorage($upload, 'fixture', $admin));
        Http::fake(['https://res.cloudinary.com/*' => Http::response('', 200, ['Content-Type' => 'image/png'])]);
        Http::preventStrayRequests();
        $asset = null;
        $admin->shouldReceive('asset')->andReturnUsing(function ($id) use (&$asset) {
            if (! $asset) {
                throw new NotFound('missing');
            }
            $this->assertSame($asset['public_id'], $id);

            return new ApiResponse($asset, []);
        });
        $upload->shouldReceive('upload')->once()->andReturnUsing(function ($file, $options) use (&$asset) {
            $this->assertFalse($options['overwrite']);
            $this->assertSame('dermora/umkm', $options['asset_folder']);
            $this->assertArrayNotHasKey('use_asset_folder_as_public_id_prefix', $options);
            $id = $options['public_id'];
            $asset = [
                'public_id' => $id,
                'secure_url' => "https://res.cloudinary.com/fixture/image/upload/v1/$id.png",
                'context' => ['custom' => $options['context']],
            ];
            // Simulate a completed upload whose response was lost.
            throw new \RuntimeException('timeout');
        });
        $this->artisan($command, ['--execute' => true])->assertFailed();
        $this->assertSame('local', $photo->fresh()->storage_provider);
        $owner = $asset['context']['custom']['dermora_migration'];
        $asset['context']['custom']['dermora_migration'] = 'wrong-owner';
        $this->artisan($command, ['--execute' => true])->assertFailed();
        $this->assertSame('local', $photo->fresh()->storage_provider);
        $asset['context']['custom']['dermora_migration'] = $owner;

        $events = UmkmPhoto::getEventDispatcher();
        UmkmPhoto::setEventDispatcher(clone $events);
        Umkm::updating(fn () => false);
        try {
            $this->artisan($command, ['--execute' => true])->assertFailed();
        } finally {
            UmkmPhoto::setEventDispatcher($events);
        }
        $this->assertSame('local', $photo->fresh()->storage_provider);
        $this->assertSame($path, $business->fresh()->photo_path);

        $this->artisan($command, ['--execute' => true])->assertSuccessful();
        $this->artisan($command, ['--execute' => true])->expectsOutputToContain('Diproses 0')->assertSuccessful();
        $this->assertSame('cloudinary', $photo->fresh()->storage_provider);
        $this->assertSame($asset['public_id'], $photo->fresh()->public_id);
        $this->assertSame(7, $photo->fresh()->sort_order);
        $this->assertTrue($photo->fresh()->is_primary);
        $this->assertNull($business->fresh()->photo_path);
        $disk->assertExists($path);
        $entries = array_map(fn ($line) => json_decode($line, true), file($journal, FILE_IGNORE_NEW_LINES));
        $this->assertSame([$asset['public_id']], array_values(array_unique(array_column($entries, 'public_id'))));
        $entry = $entries[0];
        $this->assertSame($entry['sha256'], hash_file('sha256', $disk->path($entry['path'])));
        DB::transaction(function () use ($entry) {
            $business = Umkm::lockForUpdate()->findOrFail($entry['umkm_id']);
            $photo = $business->photos()->lockForUpdate()->findOrFail($entry['photo_id']);
            $this->assertSame($entry['public_id'], $photo->public_id);
            $photo->update(['storage_provider' => 'local', 'path' => $entry['path'], 'public_id' => null, 'secure_url' => null]);
            $business->update(['photo_path' => $entry['legacy_photo_path']]);
        });
        $this->assertSame($path, $photo->fresh()->path);
        $this->assertSame($path, $business->fresh()->photo_path);
        unlink($journal);
    }
}
