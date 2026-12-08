<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleDashboardInertiaRequests;
use App\Models\BusinessCategory;
use App\Models\ClusterRun;
use App\Models\Umkm;
use App\Models\User;
use Tests\TestCase;

class AdminDashboardMigrationTest extends TestCase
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

    public function test_guests_are_redirected_with_both_dashboard_renderers(): void
    {
        foreach ([true, false] as $enabled) {
            config(['frontend.react_admin_dashboard' => $enabled]);
            $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        }
    }

    public function test_dashboard_returns_explicit_inertia_props_after_login(): void
    {
        config(['frontend.react_admin_dashboard' => true]);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = BusinessCategory::create(['name' => 'Kerajinan', 'slug' => 'kerajinan']);
        $business = Umkm::create([
            'category_id' => $category->id,
            'name' => 'Batik Contoh',
            'slug' => 'batik-contoh',
            'address' => 'Dermo',
            'latitude' => -7.77,
            'longitude' => 112.00,
            'public_phone' => '0800000000',
            'status' => 'published',
        ]);
        ClusterRun::create(['cluster_count' => 3, 'status' => 'completed']);

        $this->post(route('login.post'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'), [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleDashboardInertiaRequests::class)->version(request()) ?? '',
        ])
            ->assertOk()
            ->assertHeader('X-Inertia', 'true')
            ->assertJsonPath('component', 'Admin/Dashboard')
            ->assertJsonPath('props.totalUmkm', 1)
            ->assertJsonPath('props.publishedCount', 1)
            ->assertJsonPath('props.categories.0.count', 1)
            ->assertJsonPath('props.latestUmkms.0.hasCoordinates', true)
            ->assertJsonPath('props.latestUmkms.0.editUrl', route('admin.umkm.edit', $business))
            ->assertJsonPath('props.latestClusterCount', 3)
            ->assertJsonPath('props.layout.user.email', $admin->email)
            ->assertJsonMissingPath('props.layout.user.password')
            ->assertJsonMissingPath('props.latestUmkms.0.public_phone');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_rollback_renders_blade_on_the_same_authenticated_route(): void
    {
        config(['frontend.react_admin_dashboard' => false]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.dashboard'), [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleDashboardInertiaRequests::class)->version(request()) ?? '',
        ])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Belum ada data UMKM yang tersimpan.');
    }
}
