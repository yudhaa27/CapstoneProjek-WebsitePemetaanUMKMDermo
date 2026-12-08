<?php

namespace Tests\Feature;

use App\Http\Middleware\HandlePublicInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use Tests\TestCase;

class PublicFrontendMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'frontend.react_public_home' => true,
            'frontend.react_public_catalog' => true,
            'frontend.react_public_map' => false,
            'frontend.react_auth_login' => false,
        ]);
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
    }

    public function test_home_preserves_metadata_and_exposes_the_public_map_endpoint(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('<title>Warisan Luhur, Sentuhan Masa Depan - Batik &amp; UMKM Desa Dermo - Sistem Informasi Geografis</title>', false)
            ->assertSee('<meta name="description"', false);

        $response = $this->get(route('public.home'), $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('component', 'Public/Home')
            ->assertJsonPath('props.layout.authenticated', false)
            ->assertJsonPath('props.totalUmkm', '00')
            ->assertJsonPath('props.mapDataUrl', route('api.map.data'))
            ->assertJsonMissingPath('props.recentUmkms');
        $this->assertSame(asset('images/dermo-batik.jpg'), $response->json('props.images')['dermo-batik.jpg']);
    }

    public function test_catalog_links_keep_filters_and_return_public_records_only(): void
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);

        for ($index = 1; $index <= 10; $index++) {
            $this->business('batik-' . $index, $category)->forceFill([
                'created_at' => now()->subMinutes($index),
            ])->save();
        }
        $this->business('draf', $category, ['status' => 'draft']);

        $this->get(route('public.list', ['category' => $category->id, 'scale' => 'mikro']), $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('component', 'Public/Catalog')
            ->assertJsonPath('props.pagination.total', 10)
            ->assertJsonPath('props.pagination.lastPage', 2)
            ->assertJsonPath('props.pagination.nextUrl', route('public.list', [
                'category' => $category->id, 'scale' => 'mikro', 'page' => 2,
            ]))
            ->assertJsonPath('props.filters.category', $category->id)
            ->assertJsonCount(9, 'props.businesses')
            ->assertJsonMissingPath('props.businesses.0.public_phone');

        $this->get(route('public.detail', 'draf'))->assertNotFound();
        $this->get(route('public.detail', 'batik-1'), $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('component', 'Public/Detail')
            ->assertJsonPath('props.layout.title', 'batik-1 - Potensi UMKM Kelurahan Dermo')
            ->assertJsonPath('props.gallery.0.tag', 'FOTO UTAMA')
            ->assertJsonPath('props.gallery.1.tag', 'KATALOG KARYA')
            ->assertJsonPath('props.location.lat', -7.8)
            ->assertJsonCount(4, 'props.gallery')
            ->assertJsonMissingPath('props.business.public_phone');
    }

    public function test_public_rollbacks_are_independent_and_preserve_the_full_location(): void
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);
        $business = $this->business('batik-uji', $category);
        $catalogUrl = route('public.list', ['category' => $category->id, 'page' => 2]);
        $detailUrl = route('public.detail', $business->slug);

        config(['frontend.react_public_catalog' => false]);
        $this->get($catalogUrl)->assertOk()->assertViewIs('public.list')->assertHeader('Vary', 'X-Inertia');
        $this->get($detailUrl)->assertOk()->assertViewIs('public.detail');
        $this->get($catalogUrl, $this->inertiaHeaders())->assertStatus(409)->assertHeader('X-Inertia-Location', $catalogUrl);
        $this->get($detailUrl, $this->inertiaHeaders())->assertStatus(409)->assertHeader('X-Inertia-Location', $detailUrl);
        $this->get(route('public.home'), $this->inertiaHeaders())->assertJsonPath('component', 'Public/Home');

        config(['frontend.react_public_home' => false, 'frontend.react_public_catalog' => true]);
        $this->get(route('public.home'))->assertOk()->assertViewIs('public.home');
        $this->get(route('public.home'), $this->inertiaHeaders())->assertStatus(409)->assertHeader('X-Inertia-Location', route('public.home'));
        $this->get($detailUrl, $this->inertiaHeaders())->assertJsonPath('component', 'Public/Detail');
        $this->get(route('public.map'))->assertOk()->assertViewIs('public.map');
        $this->get(route('login'))->assertOk()->assertViewIs('admin.auth.login');
    }

    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandlePublicInertiaRequests::class)->version(request()) ?? '',
        ];
    }

    private function business(string $slug, BusinessCategory $category, array $overrides = []): Umkm
    {
        return Umkm::create([
            'name' => $slug,
            'slug' => $slug,
            'category_id' => $category->id,
            'address' => 'Kelurahan Dermo',
            'latitude' => -7.8,
            'longitude' => 112.0,
            'business_scale' => 'mikro',
            'public_phone' => '628123456789',
            'photo_path' => 'batik-uji.jpg',
            'status' => 'published',
            ...$overrides,
        ]);
    }
}
