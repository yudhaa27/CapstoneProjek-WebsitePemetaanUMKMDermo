<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleAdminInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\ClusterAssignment;
use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Models\User;
use App\Services\KModesService;
use Illuminate\Support\Facades\Exceptions;
use Tests\TestCase;

class AdminClusteringMigrationTest extends TestCase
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

    public function test_training_and_dashboard_props_use_the_existing_cluster_contract(): void
    {
        $this->get(route('admin.cluster.index'))->assertRedirect(route('login'));
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $category = BusinessCategory::create(['name' => 'Batik', 'slug' => 'batik']);
        $business = Umkm::create([
            'category_id' => $category->id,
            'name' => 'Batik Uji',
            'slug' => 'batik-uji',
            'address' => 'Dermo',
            'product_type' => 'kerajinan',
            'market_reach' => 'lokal',
            'service_type' => 'offline',
            'business_legality' => 'memiliki_legalitas',
            'ownership_status' => 'milik_sendiri',
            'status' => 'published',
        ]);
        $run = ClusterRun::create([
            'created_by' => $admin->id,
            'cluster_count' => 2,
            'data_count' => 2,
            'status' => 'completed',
            'cost' => 1.5,
            'model_version' => 'kmodes-0.12.2',
            'error_message' => 'private model file location',
        ]);
        ClusterAssignment::create([
            'cluster_run_id' => $run->id,
            'umkm_id' => $business->id,
            'cluster_label' => 'Klaster 1',
        ]);
        $this->mock(KModesService::class)->shouldReceive('runClustering')
            ->once()->with(2, $admin->id)->andReturn($run);

        $url = route('admin.cluster.index');
        $this->from($url)->post(route('admin.cluster.run'), ['k' => 11], $this->inertiaHeaders())
            ->assertRedirect($url)->assertSessionHasErrors(['k']);
        $this->from($url)->post(route('admin.cluster.run'), ['k' => 2], $this->inertiaHeaders())
            ->assertRedirect($url)->assertSessionHas('success');
        $this->get($url, $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('component', 'Admin/Cluster/Index')
            ->assertJsonPath('props.latestRun.cost', '1.50')
            ->assertJsonPath('props.latestRun.assignments.0.cluster', 'Klaster 1')
            ->assertJsonPath('props.latestRun.assignments.0.businessUrl', route('admin.umkm.show', $business))
            ->assertJsonPath('props.displayedResultRun.id', $run->id)
            ->assertJsonMissingPath('props.displayedResultRun.assignments')
            ->assertJsonPath('props.runs.0.id', $run->id)
            ->assertJsonMissingPath('props.latestRun.error_message')
            ->assertJsonMissingPath('props.layout.user.password')
            ->assertDontSee('private model file location');
    }

    public function test_failed_latest_run_keeps_admin_results_and_public_map_uses_only_the_successful_run(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = BusinessCategory::create(['name' => 'Batik', 'slug' => 'qa-batik']);
        $first = $this->business($category, 'Satu');
        $second = $this->business($category, 'Dua');
        $old = $this->createRun('completed', 2, 2, 2);
        $this->assign($old, $first, 'Klaster 3 (Lama - Lokal)');
        $this->assign($old, $second, 'Klaster 3 (Lama - Lokal)');

        $result = $this->createRun('completed', 4, 3, 0);
        $this->assign($result, $first, 'Klaster 1 (Produk - Lokal)');
        $first->update(['product_type' => 'minuman']);

        for ($i = 0; $i < 10; $i++) {
            $this->createRun('failed', 5, 7);
        }
        $latest = ClusterRun::orderByDesc('id')->firstOrFail();
        $url = route('admin.cluster.index');
        $this->get($url, $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('props.latestRun.id', $latest->id)
            ->assertJsonPath('props.latestRun.status', 'failed')
            ->assertJsonPath('props.latestRun.cost', null)
            ->assertJsonPath('props.latestRun.clusterCount', 5)
            ->assertJsonPath('props.displayedResultRun.id', $result->id)
            ->assertJsonPath('props.displayedResultRun.clusterCount', 4)
            ->assertJsonPath('props.displayedResultRun.dataCount', 3)
            ->assertJsonPath('props.displayedResultRun.cost', '0.00')
            ->assertJsonCount(1, 'props.displayedResultRun.assignments')
            ->assertJsonPath('props.displayedResultRun.assignments.0.productType', 'Minuman')
            ->assertJsonPath('props.pagination.total', 12)
            ->assertJsonPath('props.pagination.nextUrl', route('admin.cluster.index', ['page' => 2]))
            ->assertJsonCount(10, 'props.runs');

        $this->get(route('admin.cluster.index', ['page' => 2]), $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonCount(2, 'props.runs')
            ->assertJsonPath('props.pagination.currentPage', 2)
            ->assertJsonPath('props.runs.0.id', $result->id)
            ->assertJsonPath('props.latestRun.id', $latest->id)
            ->assertJsonPath('props.displayedResultRun.id', $result->id);

        $this->getJson(route('api.map.data'))->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['cluster_label' => 'Klaster 1 (Produk - Lokal)'])
            ->assertJsonFragment(['id' => $second->id, 'cluster_label' => null])
            ->assertJsonMissing(['cluster_label' => 'Klaster 3 (Lama - Lokal)']);

        $this->getJson(route('api.map.data', ['cluster' => 'Klaster 3 (Lama - Lokal)']))
            ->assertOk()->assertJsonCount(0, 'data');
        $this->get(route('public.list'), $this->inertiaHeaders())
            ->assertOk()->assertJsonFragment(['label' => 'Belum dikelompokkan']);
        $this->get(route('public.detail', $second->slug), $this->inertiaHeaders())
            ->assertOk()->assertJsonPath('props.business.cluster.label', 'Belum dikelompokkan');
    }

    public function test_empty_failed_running_and_completed_without_assignments_keep_their_actual_status(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $url = route('admin.cluster.index');
        $headers = $this->inertiaHeaders();

        $this->get($url, $headers)->assertOk()
            ->assertJsonPath('props.totalCount', 0)
            ->assertJsonPath('props.readyCount', 0)
            ->assertJsonPath('props.latestRun', null)
            ->assertJsonPath('props.displayedResultRun', null);

        $failed = $this->createRun('failed', 3, 2);
        $this->get($url, $headers)->assertOk()
            ->assertJsonPath('props.latestRun.id', $failed->id)
            ->assertJsonPath('props.latestRun.status', 'failed')
            ->assertJsonPath('props.displayedResultRun', null);

        $emptyResult = $this->createRun('completed', 3, 2);
        $this->get($url, $headers)->assertOk()
            ->assertJsonPath('props.latestRun.status', 'completed')
            ->assertJsonCount(0, 'props.latestRun.assignments')
            ->assertJsonPath('props.displayedResultRun.id', $emptyResult->id)
            ->assertJsonMissingPath('props.displayedResultRun.assignments');

        $running = $this->createRun('running', 4, 2);
        $this->get($url, $headers)->assertOk()
            ->assertJsonPath('props.latestRun.id', $running->id)
            ->assertJsonPath('props.latestRun.status', 'running')
            ->assertJsonPath('props.displayedResultRun.id', $emptyResult->id)
            ->assertJsonCount(0, 'props.displayedResultRun.assignments');
    }

    private function business(BusinessCategory $category, string $name): Umkm
    {
        return Umkm::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => strtolower($name),
            'address' => 'Dermo',
            'latitude' => -7.8,
            'longitude' => 111.9,
            'product_type' => 'makanan',
            'status' => 'published',
        ]);
    }

    private function createRun(string $status, int $k, int $count, ?float $cost = null): ClusterRun
    {
        return ClusterRun::create([
            'algorithm' => 'k-modes',
            'cluster_count' => $k,
            'data_count' => $count,
            'status' => $status,
            'cost' => $cost,
            'completed_at' => $status === 'completed' ? now() : null,
        ]);
    }

    private function assign(ClusterRun $run, Umkm $business, string $label): void
    {
        ClusterAssignment::create([
            'cluster_run_id' => $run->id,
            'umkm_id' => $business->id,
            'cluster_label' => $label,
        ]);
    }

    public function test_internal_training_errors_stay_out_of_inertia(): void
    {
        Exceptions::fake();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->mock(KModesService::class)->shouldReceive('runClustering')
            ->once()->andThrow(new \RuntimeException('Private model path C:/internal/model.bin'));
        $url = route('admin.cluster.index');
        $this->from($url)->post(route('admin.cluster.run'), ['k' => 3], $this->inertiaHeaders())
            ->assertRedirect($url);
        $this->get($url, $this->inertiaHeaders())
            ->assertOk()
            ->assertJsonPath('props.layout.error', 'Gagal menjalankan clustering. Periksa log aplikasi.')
            ->assertDontSee('C:/internal/model.bin');
    }

    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleAdminInertiaRequests::class)->version(request()) ?? '',
        ];
    }
}
