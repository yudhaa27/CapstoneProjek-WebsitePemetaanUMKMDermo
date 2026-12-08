<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleAdminManagementInertiaRequests;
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
            'frontend.react_admin_clustering' => true,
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
            ->assertJsonPath('props.runs.0.id', $run->id)
            ->assertJsonMissingPath('props.latestRun.error_message')
            ->assertJsonMissingPath('props.layout.user.password')
            ->assertDontSee('private model file location');
    }

    public function test_internal_training_errors_stay_out_of_inertia_and_rollback_stays_available(): void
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

        config(['frontend.react_admin_clustering' => false]);
        $legacy = route('admin.cluster.index', ['page' => 2]);
        $this->get($legacy)->assertOk()->assertViewIs('admin.cluster.index');
        $this->get($legacy, $this->inertiaHeaders())->assertStatus(409)->assertHeader('X-Inertia-Location', $legacy);
    }

    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleAdminManagementInertiaRequests::class)->version(request()) ?? '',
        ];
    }
}
