<?php

namespace Tests\Feature;

use App\Models\BusinessCategory;
use App\Models\User;
use App\Services\GoogleMapsLocationResolver;
use Database\Seeders\LocalAdminSeeder;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'session.driver' => 'array',
            'cache.limiter' => 'array',
        ]);
        $this->withoutVite();
        $this->artisan('migrate')->assertSuccessful();
    }

    public function test_login_blocks_five_failures_and_expires_after_one_minute(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN_ROLE]);
        $url = route('login.post');

        for ($i = 0; $i < 5; $i++) {
            $this->post($url, ['email' => $admin->email, 'password' => 'incorrect'])
                ->assertSessionHasErrors('email');
        }

        $this->postJson($url, ['email' => strtoupper($admin->email), 'password' => 'password'])
            ->assertStatus(429)->assertJsonValidationErrors('email');
        $this->assertGuest();
        $this->travel(61)->seconds();
        $this->post($url, ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_interactive_admin_provisioning_creates_without_overwriting(): void
    {
        $password = bin2hex(random_bytes(24));
        $this->artisan('admin:provision')
            ->expectsQuestion('Nama pengelola', 'Pengelola Uji')
            ->expectsQuestion('Email pengelola', 'ADMIN@example.test')
            ->expectsQuestion('Kata sandi baru (16–72 byte)', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->assertSuccessful();

        $user = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertTrue($user->isAdmin());
        $this->assertTrue(Hash::check($password, $user->password));
        $this->artisan('admin:provision')
            ->expectsQuestion('Nama pengelola', 'Nama Pengganti')
            ->expectsQuestion('Email pengelola', 'ADMIN@example.test')
            ->assertFailed();
        $this->assertSame('Pengelola Uji', $user->fresh()->name);
    }

    public function test_postgresql_connection_reads_railway_style_database_url(): void
    {
        $config = config('database.connections.pgsql');
        $config['url'] = 'postgresql://fixture:fixture@postgres.railway.internal:5432/dermora';
        $connection = (new \Illuminate\Support\ConfigurationUrlParser)->parseConfiguration($config);

        $this->assertSame('pgsql', $connection['driver']);
        $this->assertSame('postgres.railway.internal', $connection['host']);
        $this->assertSame('dermora', $connection['database']);
        $this->assertSame(5432, (int) $connection['port']);
    }

    public function test_proxy_trust_is_limited_to_the_https_scheme(): void
    {
        config(['trustedproxy.proxies' => ['127.0.0.1']]);
        foreach (['127.0.0.1' => true, '192.0.2.10' => false] as $peer => $secure) {
            $request = \Illuminate\Http\Request::create('http://dermora.test', server: [
                'REMOTE_ADDR' => $peer,
                'HTTP_X_FORWARDED_PROTO' => 'https',
                'HTTP_X_FORWARDED_HOST' => 'untrusted.example',
                'HTTP_X_FORWARDED_FOR' => '192.0.2.99',
            ]);

            app(\Illuminate\Http\Middleware\TrustProxies::class)->handle($request, fn () => response()->noContent());
            $this->assertSame($secure, $request->isSecure());
            $this->assertSame('dermora.test', $request->getHost());
            $this->assertSame($peer, $request->ip());
        }
    }

    public function test_login_has_a_separate_budget_for_the_client_ip(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post(route('login.post'), [
                'email' => "account-{$i}@example.test", 'password' => 'incorrect',
            ])->assertSessionHasErrors('email');
        }

        $this->postJson(route('login.post'), [
            'email' => 'next-account@example.test', 'password' => 'incorrect',
        ])->assertStatus(429);
    }

    public function test_mutating_web_routes_require_csrf(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN_ROLE]));
        // Exercise the real web middleware instead of its unit-test bypass.
        $this->app->instance('env', 'local');

        foreach (['login.post', 'logout', 'admin.umkm.store', 'admin.umkm.resolve-location', 'admin.cluster.run'] as $name) {
            $this->post(route($name))->assertStatus(419);
        }
    }

    public function test_upload_validation_rejects_non_images_without_writing_files(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => User::ADMIN_ROLE]));
        $category = BusinessCategory::create(['name' => 'Batik Uji', 'slug' => 'batik-uji']);

        $path = tempnam(sys_get_temp_dir(), 'dermo-upload-');
        file_put_contents($path, 'Teks biasa untuk pengujian.');
        try {
            $this->post(route('admin.umkm.store'), [
                'name' => 'Batik Uji',
                'category_id' => $category->id,
                'address' => 'Dermo',
                'business_scale' => 'mikro',
                'sales_channel' => 'gabungan',
                'product_type' => 'kerajinan',
                'market_reach' => 'lokal',
                'service_type' => 'offline',
                'business_legality' => 'belum_memiliki_legalitas',
                'ownership_status' => 'milik_sendiri',
                'status' => 'published',
                'photo' => new UploadedFile($path, 'bukan-foto.jpg', 'image/jpeg', UPLOAD_ERR_OK, true),
            ])->assertSessionHasErrors('photo');
        } finally {
            unlink($path);
        }

        $this->assertDatabaseCount('umkms', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_seed_is_opt_in_and_cannot_overwrite_accounts_or_run_in_production(): void
    {
        $seeder = app(LocalAdminSeeder::class);
        config(['seeding.local_admin_email' => null, 'seeding.local_admin_password' => null]);
        $seeder->run();
        $this->assertDatabaseCount('users', 0);

        $email = 'seed-test@example.test';
        $password = 'temporary-test-passphrase';
        config(['seeding.local_admin_email' => $email, 'seeding.local_admin_password' => $password]);
        $this->app->instance('env', 'production');
        $seeder->run();
        $this->assertDatabaseCount('users', 0);

        $this->app->instance('env', 'testing');
        $seeder->run();
        $admin = User::where('email', $email)->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));

        config(['seeding.local_admin_password' => 'different-test-passphrase']);
        $seeder->run();
        $this->assertTrue(Hash::check($password, $admin->refresh()->password));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_location_resolver_accepts_local_coordinates_and_rejects_unapproved_input_without_network(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN_ROLE]));
        $this->partialMock(GoogleMapsLocationResolver::class)
            ->shouldAllowMockingProtectedMethods()->shouldNotReceive('resolveIpv4');
        $url = route('admin.umkm.resolve-location');

        $this->postJson($url, ['url' => ['unexpected']])->assertUnprocessable();
        $this->postJson($url, ['url' => str_repeat('a', 4097)])->assertUnprocessable();
        $this->postJson($url, ['url' => '-7.803450, 111.986120'])
            ->assertOk()->assertJsonPath('lat', -7.80345)->assertJsonPath('lng', 111.98612);
        $this->postJson($url, ['url' => 'https://www.google.com/maps?q=-7.803450%2C111.986120'])
            ->assertOk()->assertJsonPath('source', 'direct');
        foreach (['https://example.test/maps', 'http://maps.app.goo.gl/test', 'https://www.google.com/search', '91.000, 180.001'] as $input) {
            $this->postJson($url, ['url' => $input])->assertNotFound();
        }
    }

    public function test_location_resolver_checks_each_hop_and_stops_on_unapproved_redirects(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN_ROLE]));
        $resolver = $this->partialMock(GoogleMapsLocationResolver::class)->shouldAllowMockingProtectedMethods();
        $host = 'maps.app.goo.gl';
        $resolver->shouldReceive('resolveIpv4')->with($host)->twice()->andReturn('8.8.8.8');
        $resolver->shouldReceive('head')->once()->with("https://$host/one", $host, '8.8.8.8')
            ->andReturn(new Response(new PsrResponse(302, ['Location' => '/two'])));
        $resolver->shouldReceive('head')->once()->with("https://$host/two", $host, '8.8.8.8')
            ->andReturn(new Response(new PsrResponse(302, ['Location' => 'https://example.test/next'])));

        $this->postJson(route('admin.umkm.resolve-location'), ['url' => "https://$host/one"])->assertNotFound();
    }

    public function test_location_resolver_rejects_non_global_dns_and_accepts_pinned_google_destinations(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN_ROLE]));
        $resolver = $this->partialMock(GoogleMapsLocationResolver::class)->shouldAllowMockingProtectedMethods();
        $host = 'maps.app.goo.gl';
        $resolver->shouldReceive('resolveIpv4')->with($host)->twice()->andReturn('127.0.0.1', '8.8.8.8');
        $resolver->shouldReceive('head')->once()->with("https://$host/test", $host, '8.8.8.8')
            ->andReturn(new Response(new PsrResponse(302, [
                'Location' => 'https://www.google.com/maps?q=-7.803450%2C111.986120',
            ])));

        $url = route('admin.umkm.resolve-location');
        $this->postJson($url, ['url' => "https://$host/test"])->assertNotFound();
        $this->postJson($url, ['url' => "https://$host/test"])
            ->assertOk()->assertJsonPath('source', 'url_resolved')->assertJsonPath('lat', -7.80345);
    }
}
