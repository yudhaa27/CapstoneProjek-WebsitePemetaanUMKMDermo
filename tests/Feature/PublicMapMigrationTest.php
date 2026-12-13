<?php

namespace Tests\Feature;

use App\Http\Middleware\HandlePublicInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\ClusterAssignment;
use App\Models\ClusterRun;
use App\Models\Umkm;
use Tests\TestCase;

class PublicMapMigrationTest extends TestCase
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

    public function test_map_serves_metadata_and_explicit_inertia_props(): void
    {
        [$category, $business, $assignment] = $this->markerFixture();

        $this->get(route('public.map'))
            ->assertOk()
            ->assertSee('<title>Peta Persebaran Lokasi UMKM Kelurahan Dermo - Sistem Informasi Geografis</title>', false);

        $this->get(route('public.map'), $this->inertiaHeaders())
            ->assertOk()
            ->assertHeader('X-Inertia', 'true')
            ->assertJsonPath('component', 'Public/Map')
            ->assertJsonPath('props.layout.currentRoute', 'public.map')
            ->assertJsonPath('props.mapDataUrl', route('api.map.data'))
            ->assertJsonPath('props.categories.0', ['id' => $category->id, 'name' => $category->name])
            ->assertJsonPath('props.clusters.0', $assignment->cluster_label)
            ->assertJsonMissingPath('props.latestRun');

        $this->getJson(route('api.map.data', [
            'category' => $category->id,
            'cluster' => $assignment->cluster_label,
        ]))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $business->id)
            ->assertJsonPath('data.0.lat', -7.8)
            ->assertJsonPath('data.0.lng', 112)
            ->assertJsonPath('data.0.detail_url', route('public.detail', $business->slug));
    }


    public function test_map_keeps_its_query_when_opened_directly_or_through_inertia(): void
    {
        $url = route('public.map', ['search' => 'batik uji']);

        $this->get($url)
            ->assertOk()
            ->assertViewIs('public-inertia')
            ->assertHeader('Vary', 'X-Inertia');

        $this->get($url, $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('component', 'Public/Map')
            ->assertJsonPath('url', '/peta?search=batik%20uji');
    }

    public function test_map_data_returns_empty_when_the_category_and_cluster_do_not_match(): void
    {
        [$category, $business, $assignment] = $this->markerFixture();
        $otherCategory = BusinessCategory::create(['name' => 'Kuliner Uji', 'slug' => 'kuliner-uji']);

        $this->getJson(route('api.map.data', ['category' => $otherCategory->id, 'cluster' => $assignment->cluster_label]))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('count', 0)
            ->assertJsonPath('data', []);

        $this->getJson(route('api.map.data', ['category' => $category->id, 'cluster' => $assignment->cluster_label]))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $business->id);
    }

    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandlePublicInertiaRequests::class)->version(request()) ?? '',
        ];
    }

    private function markerFixture(): array
    {
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);
        $business = Umkm::create([
            'category_id' => $category->id,
            'name' => 'Batik Uji',
            'slug' => 'batik-uji',
            'address' => 'Dermo',
            'latitude' => -7.8,
            'longitude' => 112,
            'status' => 'published',
        ]);
        $run = ClusterRun::create(['cluster_count' => 3, 'status' => 'completed']);
        $assignment = ClusterAssignment::create([
            'cluster_run_id' => $run->id,
            'umkm_id' => $business->id,
            'cluster_label' => 'Klaster 1',
        ]);

        return [$category, $business, $assignment];
    }
}
