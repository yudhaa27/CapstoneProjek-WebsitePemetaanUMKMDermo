<?php

namespace Tests\Feature;

use App\Http\Middleware\HandlePublicInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\Models\UmkmPhoto;
use App\Models\User;
use App\Services\LegacyUmkmPhotoBackfill;
use App\Services\Photos\CloudinaryPhotoStorage;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UmkmPhotoGalleryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (DB::getDriverName() === 'pgsql') {
            $identity = DB::selectOne('select current_database() as name, inet_server_port() as port');
            $this->assertStringStartsWith('photo_2d_', $identity->name);
            $this->assertSame(55549, (int) $identity->port);
        } else {
            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => ':memory:',
                'database.connections.sqlite.url' => null,
            ]);
        }
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_gallery_limit_primary_order_and_public_props(): void
    {
        $data = $this->businessData();
        $this->post(route('admin.umkm.store'), [
            ...$data,
            'photos' => array_map(fn ($i) => $this->file("photo-$i.png"), range(0, 4)),
            'primary_photo_index' => 2,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.umkm.index'));

        $business = Umkm::sole();
        $ordered = $business->photos;
        $this->assertCount(5, $ordered);
        $this->assertSame([2, 0, 1, 3, 4], $ordered->pluck('sort_order')->all());
        $this->assertSame($ordered->first()->path, $business->photo_path);
        $this->assertNull($business->latitude);
        $this->assertNull($business->longitude);
        Storage::disk('public')->assertExists($ordered->pluck('path')->all());

        $this->get(route('public.detail', $business->slug), $this->publicHeaders())
            ->assertOk()
            ->assertJsonCount(5, 'props.gallery')
            ->assertJsonPath('props.gallery.0.source', 'upload')
            ->assertJsonPath('props.gallery.0.primary', true)
            ->assertJsonPath('props.gallery.0.src', asset('storage/' . $business->photo_path))
            ->assertJsonPath('props.gallery.1.primary', false);

        $this->post(route('admin.umkm.update', $business), [
            ...$data, '_method' => 'PUT', 'photos' => [$this->file('excess.png')],
        ])->assertSessionHasErrors('photos');
        $this->assertCount(5, Storage::disk('public')->allFiles());
        $this->assertSame($ordered->pluck('id')->all(), $business->photos()->pluck('id')->all());

        $newPrimary = $ordered[2];
        $this->post(route('admin.umkm.update', $business), [
            ...$data, '_method' => 'PUT', 'primary_photo_id' => $newPrimary->id,
        ])->assertSessionHasNoErrors();
        $this->assertSame($newPrimary->path, $business->fresh()->photo_path);
        $this->assertSame([1, 0, 2, 3, 4], $business->photos()->pluck('sort_order')->all());

        $this->post(route('admin.umkm.update', $business), [
            ...$data, '_method' => 'PUT',
            'remove_photo_ids' => [$newPrimary->id, $ordered[4]->id],
            'photos' => [$this->file('new.png')],
        ])->assertSessionHasNoErrors();
        $this->assertSame([0, 2, 3, 4], $business->photos()->pluck('sort_order')->all());
        $this->assertSame($ordered[1]->path, $business->fresh()->photo_path);
        Storage::disk('public')->assertMissing([$newPrimary->path, $ordered[4]->path]);

        $this->post(route('admin.umkm.update', $business), [
            ...$data, '_method' => 'PUT', 'remove_photo_ids' => $business->photos()->pluck('id')->all(),
        ])->assertSessionHasNoErrors();
        $this->assertSame(0, $business->photos()->count());
        $this->assertNull($business->fresh()->photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->get(route('public.detail', $business->slug), $this->publicHeaders())
            ->assertOk()->assertJsonPath('props.gallery.0.source', 'context');
    }

    public function test_untrusted_inputs_and_cleanup_after_database_failure(): void
    {
        $data = $this->businessData();
        $url = route('admin.umkm.store');
        $this->post($url, [...$data, 'photos' => array_fill(0, 6, $this->file('same.png'))])
            ->assertSessionHasErrors('photos');
        $this->post($url, [...$data, 'photos' => [$this->file('large.png')->size(2049)]])
            ->assertSessionHasErrors('photos.0');
        $invalid = tmpfile();
        fwrite($invalid, '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
        try {
            $renamedSvg = new UploadedFile(stream_get_meta_data($invalid)['uri'], 'fake.png', 'image/png', UPLOAD_ERR_OK, true);
            $this->post($url, [...$data, 'photos' => [$renamedSvg]])->assertSessionHasErrors('photos.0');
        } finally {
            fclose($invalid);
        }

        $business = Umkm::create([...$data, 'slug' => 'uji']);
        $other = Umkm::create([...$data, 'slug' => 'lain']);
        $otherPhoto = $other->photos()->create(['path' => 'umkm-images/shared.png', 'is_primary' => true, 'sort_order' => 0]);
        $update = route('admin.umkm.update', $business);
        $this->post($update, [...$data, '_method' => 'PUT', 'remove_photo_ids' => [$otherPhoto->id], 'photos' => [$this->file('new.png')]])
            ->assertSessionHasErrors('remove_photo_ids');
        $this->post($update, [...$data, '_method' => 'PUT', 'primary_photo_id' => $otherPhoto->id])
            ->assertSessionHasErrors('primary_photo_id');
        $this->post($update, [...$data, '_method' => 'PUT', 'photos' => [$this->file('new.png')], 'primary_photo_index' => 1])
            ->assertSessionHasErrors('primary_photo_index');
        $this->assertSame([], Storage::disk('public')->allFiles());

        $old = 'umkm-images/old.png';
        Storage::disk('public')->put($old, 'old');
        $business->update(['photo_path' => $old]);
        app(LegacyUmkmPhotoBackfill::class)->run();
        DB::unprepared("CREATE TRIGGER photo_test_failure BEFORE UPDATE OF photo_path ON umkms WHEN NEW.photo_path <> OLD.photo_path BEGIN SELECT RAISE(ABORT, 'fixture rejects update'); END");
        $this->post($update, [...$data, '_method' => 'PUT', 'photos' => [$this->file('new.png')], 'primary_photo_index' => 0])
            ->assertSessionHasErrors('photos');
        $this->assertSame($old, $business->fresh()->photo_path);
        $this->assertSame([$old], Storage::disk('public')->allFiles());
        $this->assertSame([$old], $business->photos()->pluck('path')->all());

        DB::unprepared("CREATE TRIGGER umkm_delete_failure BEFORE DELETE ON umkms BEGIN SELECT RAISE(ABORT, 'fixture rejects deletion'); END");
        $this->delete(route('admin.umkm.destroy', $business))
            ->assertRedirect(route('admin.umkm.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($business);
        $this->assertSame([$old], $business->photos()->pluck('path')->all());
        Storage::disk('public')->assertExists($old);
    }

    public function test_additive_backfill_preserves_oversized_and_shared_legacy_paths(): void
    {
        $migration = require database_path('migrations/2026_12_14_000000_create_umkm_photos_table.php');
        $migration->down();
        $data = $this->businessData();
        $legacy = 'umkm-images/shared.png';
        Storage::disk('public')->put($legacy, str_repeat('0', 3 * 1024 * 1024));
        $one = Umkm::create([...$data, 'slug' => 'satu', 'photo_path' => $legacy]);
        $two = Umkm::create([...$data, 'slug' => 'dua', 'photo_path' => $legacy]);
        Umkm::create([...$data, 'slug' => 'unsafe', 'photo_path' => 'umkm-images/../other.png']);
        $this->assertFalse(UmkmPhoto::managedPath('umkm-images/.. /other.png'));
        Umkm::create([...$data, 'slug' => 'missing', 'photo_path' => 'umkm-images/missing.png']);
        $migration->up();
        app(LegacyUmkmPhotoBackfill::class)->run();

        $this->assertDatabaseCount('umkm_photos', 3);
        $this->assertSame($legacy, $one->primaryPhoto->path);
        $this->assertSame($legacy, $two->primaryPhoto->path);
        $this->assertSame(3 * 1024 * 1024, Storage::disk('public')->size($legacy));
        $this->artisan('umkm:photos-audit')->expectsOutputToContain('path dipakai bersama')
            ->expectsOutputToContain('file hilang')->expectsOutputToContain('path tidak aman')->assertSuccessful();

        $this->post(route('admin.umkm.update', $one), [...$data, '_method' => 'PUT'])
            ->assertSessionHasNoErrors();
        $this->assertSame($legacy, $one->fresh()->photo_path);
        $this->delete(route('admin.umkm.destroy', $one))->assertRedirect();
        Storage::disk('public')->assertExists($legacy);
        $this->assertDatabaseMissing('umkm_photos', ['umkm_id' => $one->id]);
        $this->delete(route('admin.umkm.destroy', $two))->assertRedirect();
        Storage::disk('public')->assertMissing($legacy);
    }

    public function test_storage_failure_preserves_existing_photo_and_logs_failed_delete(): void
    {
        $data = $this->businessData();
        $path = 'umkm-images/old.png';
        $business = Umkm::create([...$data, 'slug' => 'existing', 'photo_path' => $path]);
        $business->photos()->create(['path' => $path, 'sort_order' => 0, 'is_primary' => true]);
        $disk = \Mockery::mock(\Illuminate\Filesystem\FilesystemAdapter::class);
        $disk->shouldReceive('putFileAs')->once()->andReturn(false);
        $disk->shouldReceive('exists')->once()->with(\Mockery::on(fn ($name) => $name !== $path))->andReturn(false);
        Storage::shouldReceive('disk')->with('public')->andReturn($disk);

        $this->post(route('admin.umkm.update', $business), [...$data, '_method' => 'PUT', 'photos' => [$this->file('new.png')]])
            ->assertSessionHasErrors('photos');
        $this->assertSame($path, $business->fresh()->photo_path);
        $this->assertSame([$path], $business->photos()->pluck('path')->all());

        Log::spy();
        $disk->shouldReceive('exists')->with($path)->once()->andReturn(true);
        $disk->shouldReceive('delete')->with($path)->once()->andReturn(false);
        $this->delete(route('admin.umkm.destroy', $business))->assertRedirect();
        $this->assertModelMissing($business);
        Log::shouldHaveReceived('warning')->with('Unable to remove unreferenced UMKM photo.', ['path' => $path])->once();
    }

    public function test_partial_index_rejects_two_primary_photos_in_sqlite(): void
    {
        $business = Umkm::create([...$this->businessData(), 'slug' => 'uji']);
        $business->photos()->create(['path' => 'umkm-images/one.png', 'is_primary' => true]);
        $this->expectException(QueryException::class);
        $business->photos()->create(['path' => 'umkm-images/two.png', 'is_primary' => true]);
    }

    public function test_mixed_provider_crud_and_cleanup_follow_each_photo(): void
    {
        $api = \Mockery::mock(UploadApi::class);
        $this->app->instance(CloudinaryPhotoStorage::class, new CloudinaryPhotoStorage($api, 'fixture'));
        $data = [...$this->businessData(), 'latitude' => -7.77, 'longitude' => 111.99];
        config(['umkm_photos.provider' => 'local']);
        $this->post(route('admin.umkm.store'), [...$data, 'photos' => [$this->file('local.png')]])->assertSessionHasNoErrors();
        $business = Umkm::where('name', $data['name'])->latest('id')->firstOrFail();
        $local = $business->photos()->firstOrFail();

        $response = fn ($file, $options) => new ApiResponse([
            'public_id' => $options['public_id'],
            'secure_url' => "https://res.cloudinary.com/fixture/image/upload/v1/{$options['public_id']}.png",
        ], []);
        config(['umkm_photos.provider' => 'cloudinary']);
        $api->shouldReceive('upload')->once()->andReturnUsing($response);
        $this->put(route('admin.umkm.update', $business), [
            ...$data, 'photos' => [$this->file('cloud.png')], 'primary_photo_index' => 0,
        ])->assertSessionHasNoErrors();
        $cloud = $business->photos()->where('storage_provider', 'cloudinary')->firstOrFail();
        $this->assertTrue($cloud->is_primary);
        $this->assertNull($business->fresh()->photo_path);
        $this->getJson(route('api.map.data'))->assertJsonFragment(['photo_url' => $cloud->secure_url]);
        $this->get(route('public.detail', $business->slug), $this->publicHeaders())
            ->assertJsonFragment(['src' => $cloud->secure_url])->assertJsonFragment(['src' => $local->url()]);

        $api->shouldReceive('upload')->once()->andReturnUsing($response);
        $api->shouldReceive('destroy')->once()->withArgs(fn ($id) => $id !== $cloud->public_id)
            ->andReturn(new ApiResponse(['result' => 'ok'], []));
        $this->put(route('admin.umkm.update', $business), [
            ...$data, 'photos' => [$this->file('rollback.png')], 'remove_photo_ids' => [PHP_INT_MAX],
        ])->assertSessionHasErrors();
        $this->assertSame(2, $business->photos()->count());

        Log::spy();
        $api->shouldReceive('upload')->once()->andReturnUsing($response);
        $api->shouldReceive('upload')->once()->andThrow(new \RuntimeException('temporary failure'));
        $api->shouldReceive('destroy')->once()->withArgs(fn ($id) => $id !== $cloud->public_id)
            ->andReturn(new ApiResponse(['result' => 'ok'], []));
        $this->put(route('admin.umkm.update', $business), [
            ...$data, 'photos' => [$this->file('partial.png'), $this->file('timeout.png')],
        ])->assertSessionHasErrors('photos');
        $this->assertSame(2, $business->photos()->count());

        config(['umkm_photos.provider' => 'local']);
        $api->shouldReceive('destroy')->once()->with($cloud->public_id, ['resource_type' => 'image', 'invalidate' => true])
            ->andThrow(new \RuntimeException('internal diagnostic'));
        $this->put(route('admin.umkm.update', $business), [
            ...$data, 'remove_photo_ids' => [$cloud->id],
        ])->assertSessionHasNoErrors();
        $this->assertSame($local->path, $business->fresh()->photo_path);
        Log::shouldHaveReceived('warning')->with('Unable to remove unreferenced UMKM photo.', ['public_id' => $cloud->public_id]);
        $this->delete(route('admin.umkm.destroy', $business))->assertRedirect();
        Storage::disk('public')->assertMissing($local->path);
    }

    private function file(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9x0AAAAASUVORK5CYII='
        ));
    }

    private function publicHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandlePublicInertiaRequests::class)->version(request()) ?? '',
        ];
    }

    private function businessData(): array
    {
        return [
            'category_id' => BusinessCategory::firstOrCreate(['slug' => 'batik'], ['name' => 'Batik'])->id,
            'name' => 'Batik Uji Galeri',
            'address' => 'Kelurahan Dermo',
            'business_scale' => 'mikro',
            'sales_channel' => 'offline',
            'product_type' => 'kerajinan',
            'market_reach' => 'lokal',
            'service_type' => 'offline',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'status' => 'published',
        ];
    }
}

