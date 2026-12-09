<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleLoginInertiaRequests;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginMigrationTest extends TestCase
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

    public function test_login_uses_laravel_errors_and_redirects_to_the_intended_document(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $login = route('login');
        $intended = route('admin.umkm.create');
        $this->get($intended)->assertRedirect($login);

        $this->get($login)->assertOk()
            ->assertSee('<title>Login Pengelola | SIG UMKM Dermo</title>', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->from($login)->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'incorrect',
        ], $this->headers())->assertRedirect($login)->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->get($login, $this->headers())
            ->assertOk()
            ->assertJsonPath('component', 'Auth/Login')
            ->assertJsonPath('props.loginUrl', route('login.post'))
            ->assertJsonPath('props.oldEmail', $admin->email)
            ->assertJsonPath('props.errors.email', 'Email atau password yang Anda masukkan salah.')
            ->assertJsonMissingPath('props.password')
            ->assertDontSee('incorrect');

        $this->post(route('login.post'), [
            'email' => $admin->email, 'password' => 'password', 'remember' => true,
        ], $this->headers())->assertStatus(409)
            ->assertHeader('X-Inertia-Location', $intended)
            ->assertCookie(Auth::guard()->getRecallerName())
            ->assertSessionHas('success');
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect($login)->assertSessionHas('info', 'Anda telah berhasil keluar.');
        $this->assertGuest();
        $this->get($login, $this->headers())->assertJsonPath('props.info', 'Anda telah berhasil keluar.');
    }

    public function test_legacy_login_url_redirects_get_requests_without_accepting_credentials(): void
    {
        $this->assertSame('/admin/login', route('login', absolute: false));
        $this->assertSame('/admin/login', route('login.post', absolute: false));
        $this->get('/login')->assertRedirect(route('login'));
        $this->post('/login')->assertMethodNotAllowed();
        $this->assertGuest();
    }

    public function test_login_exposes_session_flash_on_a_direct_visit(): void
    {
        $login = route('login', ['from' => 'admin']);

        $this->withSession(['info' => 'Sesi berakhir'])->get($login)
            ->assertOk()
            ->assertViewIs('login-inertia')
            ->assertInertia(fn ($page) => $page->component('Auth/Login')->where('info', 'Sesi berakhir'));
    }

    private function headers(): array
    {
        return [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleLoginInertiaRequests::class)->version(request()) ?? '',
        ];
    }
}
