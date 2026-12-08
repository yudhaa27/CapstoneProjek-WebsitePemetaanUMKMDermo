<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleAdminManagementInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUmkmMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'frontend.react_admin_umkm' => true,
        ]);
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
    }

    public function test_umkm_form_inputs_and_multipart_crud_keep_validation_and_flash(): void
    {
        Storage::fake('public');
        $this->get(route('admin.umkm.create'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = BusinessCategory::create(['name' => 'Batik', 'slug' => 'batik']);
        $headers = $this->inertiaHeaders();

        $this->get(route('admin.umkm.create'), $headers)
            ->assertOk()
            ->assertJsonPath('component', 'Admin/Umkm/Form')
            ->assertJsonPath('props.values.status', 'published')
            ->assertJsonPath('props.options.product_type.kerajinan', 'Kerajinan')
            ->assertJsonPath('props.resolveUrl', route('admin.umkm.resolve-location'))
            ->assertJsonMissingPath('props.layout.user.password');

        $this->from(route('admin.umkm.create'))->post(route('admin.umkm.store'), ['name' => 'Uji'], $headers)
            ->assertRedirect(route('admin.umkm.create'))
            ->assertSessionHasErrors(['category_id', 'product_type', 'market_reach', 'service_type', 'business_legality', 'ownership_status']);

        $record = [
            'name' => 'Batik Uji',
            'category_id' => $category->id,
            'address' => 'Dermo',
            'latitude' => -7.80345,
            'longitude' => 111.98612,
            'business_scale' => 'mikro',
            'sales_channel' => 'gabungan',
            'product_type' => 'kerajinan',
            'market_reach' => 'lokal',
            'service_type' => 'offline',
            'business_legality' => 'belum_memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'status' => 'published',
        ];

        $this->post(route('admin.umkm.store'), [...$record, 'photo' => $this->photo('first.png')], $headers)
            ->assertRedirect(route('admin.umkm.index'))
            ->assertSessionHas('success', 'Data UMKM berhasil ditambahkan ke database.');

        $business = Umkm::where('name', $record['name'])->firstOrFail();
        $original = $business->photo_path;
        Storage::disk('public')->assertExists($original);

        $this->get(route('admin.umkm.index', ['category' => $category->id, 'status' => 'published']), $headers)
            ->assertOk()
            ->assertJsonPath('component', 'Admin/Umkm/Index')
            ->assertJsonPath('props.pagination.total', 1)
            ->assertJsonPath('props.businesses.0.showUrl', route('admin.umkm.show', $business));
        $this->get(route('admin.umkm.edit', $business), $headers)
            ->assertOk()
            ->assertJsonPath('props.editing', true)
            ->assertJsonPath('props.photoUrl', asset('storage/' . $original));

        $this->post(route('admin.umkm.update', $business), [
            ...$record, '_method' => 'PUT', 'market_reach' => 'nasional',
            'photo' => $this->photo('new.png'),
        ], $headers)->assertRedirect(route('admin.umkm.index'))
            ->assertSessionHas('success', 'Data UMKM berhasil diperbarui.');

        Storage::disk('public')->assertMissing($original);
        $business->refresh();
        Storage::disk('public')->assertExists($business->photo_path);
        $this->get(route('admin.umkm.show', $business), $headers)
            ->assertOk()
            ->assertJsonPath('component', 'Admin/Umkm/Show')
            ->assertJsonPath('props.business.marketReach', 'Nasional')
            ->assertJsonPath('props.business.location.0', -7.80345);

        $this->delete(route('admin.umkm.destroy', $business), [], $headers)
            ->assertRedirect(route('admin.umkm.index'))
            ->assertSessionHas('success', 'Data UMKM berhasil dihapus.');
        Storage::disk('public')->assertMissing($business->photo_path);
        $this->assertModelMissing($business);
    }

    public function test_rollback_renders_blade_and_preserves_query_on_inertia_visit(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        config(['frontend.react_admin_umkm' => false]);
        $url = route('admin.umkm.index', ['status' => 'published', 'page' => 2]);

        $this->get($url)->assertOk()->assertViewIs('admin.umkm.index');
        $this->get($url, $this->inertiaHeaders())->assertStatus(409)->assertHeader('X-Inertia-Location', $url);
        $this->get(route('admin.umkm.create'))->assertOk()->assertViewIs('admin.umkm.create');

        $this->postJson(route('admin.umkm.resolve-location'), ['url' => '-7.803450,111.986120'])
            ->assertOk()->assertJsonPath('lat', -7.80345)->assertJsonPath('lng', 111.98612);
    }

    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleAdminManagementInertiaRequests::class)->version(request()) ?? '',
        ];
    }

    private function photo(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9x0AAAAASUVORK5CYII='
        ));
    }
}
