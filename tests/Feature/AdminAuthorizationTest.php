<?php

namespace Tests\Feature;

use App\Models\BusinessCategory;
use App\Models\Umkm;
use App\Models\User;
use App\Services\KModesService;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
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

    public function test_non_admin_cannot_access_any_admin_route_or_mutate_data(): void
    {
        $business = $this->business();
        $user = User::factory()->create(['role' => 'member']);
        $this->actingAs($user);
        $this->mock(KModesService::class)->shouldNotReceive('runClustering');

        $routes = [
            ['GET', 'admin.dashboard'],
            ['HEAD', 'admin.umkm.index'],
            ['GET', 'admin.umkm.index'],
            ['GET', 'admin.umkm.create'],
            ['POST', 'admin.umkm.store'],
            ['POST', 'admin.umkm.resolve-location'],
            ['GET', 'admin.umkm.show', $business],
            ['GET', 'admin.umkm.edit', $business],
            ['PUT', 'admin.umkm.update', $business],
            ['PATCH', 'admin.umkm.update', $business],
            ['DELETE', 'admin.umkm.destroy', $business],
            ['GET', 'admin.cluster.index'],
            ['POST', 'admin.cluster.run'],
        ];

        foreach ($routes as $entry) {
            [$method, $route] = $entry;
            $url = route($route, $entry[2] ?? []);
            $this->call($method, $url)->assertForbidden();
            $this->json($method, $url, [], ['X-Inertia' => 'true'])->assertForbidden();
        }

        $this->get(route('admin.umkm.show', 99999))->assertForbidden();
        $this->post(route('admin.umkm.update', $business), ['_method' => 'PUT'])->assertForbidden();
        $this->assertModelExists($business);
        $this->assertDatabaseCount('umkms', 1);
        $this->assertDatabaseCount('cluster_runs', 0);

        foreach (['public.home', 'public.list', 'public.map', 'api.map.data'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('public.detail', $business->slug))->assertOk();
    }

    public function test_guests_and_non_admin_credentials_do_not_open_the_admin_portal(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->postJson(route('admin.cluster.run'), ['k' => 2])->assertUnauthorized();

        $this->from(route('login'))->post(route('login.post'), [
            'email' => $member->email, 'password' => 'password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }


    public function test_admin_can_open_every_admin_page(): void
    {
        $business = $this->business();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            'admin.dashboard' => 'Admin/Dashboard',
            'admin.umkm.index' => 'Admin/Umkm/Index',
            'admin.umkm.create' => 'Admin/Umkm/Form',
            'admin.umkm.show' => 'Admin/Umkm/Show',
            'admin.umkm.edit' => 'Admin/Umkm/Form',
            'admin.cluster.index' => 'Admin/Cluster/Index',
        ] as $route => $component) {
            $parameters = in_array($route, ['admin.umkm.show', 'admin.umkm.edit']) ? $business : [];
            $this->get(route($route, $parameters))->assertOk()->assertViewIs('inertia')
                ->assertInertia(fn ($page) => $page->component($component));
        }
    }

    private function business(): Umkm
    {
        $category = BusinessCategory::create(['name' => 'Batik', 'slug' => 'batik']);

        return Umkm::create([
            'category_id' => $category->id,
            'name' => 'Batik Uji',
            'slug' => 'batik-uji',
            'address' => 'Dermo',
            'status' => 'published',
        ]);
    }
}
