<?php

namespace Tests\Feature;

use App\Http\Middleware\HandlePublicInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\Models\User;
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
            ->assertJsonPath('props.layout.canAccessAdmin', false)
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
            ->assertJsonPath('props.gallery.0.source', 'upload')
            ->assertJsonPath('props.gallery.0.primary', true)
            ->assertJsonPath('props.location.lat', -7.8)
            ->assertJsonCount(1, 'props.gallery')
            ->assertJsonMissingPath('props.business.public_phone');
    }


    public function test_direct_and_inertia_catalog_visits_preserve_the_full_location(): void
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);
        $business = $this->business('batik-uji', $category);
        $catalogUrl = route('public.list', ['category' => $category->id, 'page' => 2]);
        $detailUrl = route('public.detail', $business->slug);

        $this->get($catalogUrl)->assertOk()->assertViewIs('public-inertia')->assertHeader('Vary', 'X-Inertia')
            ->assertInertia(fn ($page) => $page->component('Public/Catalog')->where('pagination.currentPage', 2));
        $this->get($catalogUrl, $this->inertiaHeaders())->assertOk()
            ->assertJsonPath('component', 'Public/Catalog')
            ->assertJsonPath('url', '/umkm?category=' . $category->id . '&page=2');
        $this->get($detailUrl)->assertOk()->assertViewIs('public-inertia')
            ->assertInertia(fn ($page) => $page->component('Public/Detail'));
    }

    public function test_catalog_and_detail_share_whatsapp_normalization_and_detail_keeps_its_message(): void
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);
        $name = 'Batik Nusa & Kopi + Dermo';
        $business = $this->business('kontak-valid', $category, [
            'name' => $name,
            'public_phone' => '0812-3456 7890',
        ]);
        $invalid = $this->business('kontak-invalid', $category, ['public_phone' => '0812 ABC 34567890']);
        $missing = $this->business('tanpa-kontak', $category, ['public_phone' => null]);
        $url = 'https://wa.me/6281234567890';

        $catalog = $this->get(route('public.list'), $this->inertiaHeaders())->assertOk();
        $links = collect($catalog->json('props.businesses'))->pluck('whatsappUrl', 'id')->all();
        $this->assertSame($url, $links[$business->id]);
        $this->assertNull($links[$invalid->id]);
        $this->assertNull($links[$missing->id]);

        $detail = $this->get(route('public.detail', $business->slug), $this->inertiaHeaders())->assertOk();
        $message = "Halo $name, saya melihat produk/usaha Anda di Website Pemetaan UMKM Kelurahan Dermo.";
        $detail->assertJsonPath('props.business.whatsappUrl', $url.'?text='.rawurlencode($message));

        foreach ([$invalid, $missing] as $item) {
            $this->get(route('public.detail', $item->slug), $this->inertiaHeaders())
                ->assertOk()
                ->assertJsonPath('props.business.whatsappUrl', null);
        }
    }

    public function test_public_layout_offers_dashboard_navigation_only_to_admins(): void
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);
        $business = $this->business('batik-uji', $category);
        $urls = [
            route('public.home'),
            route('public.list'),
            route('public.detail', $business->slug),
            route('public.map'),
        ];

        foreach ([null, 'member', User::ADMIN_ROLE] as $role) {
            if ($role !== null) {
                $this->actingAs(User::factory()->create(['role' => $role]));
            }
            $isAdmin = $role === User::ADMIN_ROLE;

            foreach ($urls as $url) {
                $response = $this->get($url, $this->inertiaHeaders())
                    ->assertOk()
                    ->assertJsonPath('props.layout.canAccessAdmin', $isAdmin)
                    ->assertJsonMissingPath('props.layout.urls.login');

                if ($isAdmin) {
                    $response->assertJsonPath('props.layout.urls.dashboard', route('admin.dashboard'));
                } else {
                    $response->assertJsonMissingPath('props.layout.urls.dashboard');
                }
            }
        }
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
