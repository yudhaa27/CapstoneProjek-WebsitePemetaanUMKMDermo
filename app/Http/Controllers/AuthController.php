<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login admin
     */
    public function showLogin(Request $request): View|Response|HttpResponse
    {
        if ($request->user()?->isAdmin()) {
            return $this->leaveLogin($request, redirect()->route('admin.dashboard'));
        }

        if (config('frontend.react_auth_login')) {
            return Inertia::render('Auth/Login', [
                'logoUrl' => asset('images/logo-kelurahan-dermo.png'),
                'loginUrl' => route('login.post'),
                'homeUrl' => route('public.home'),
                'csrfToken' => $request->session()->token(),
                'info' => $request->session()->get('info'),
                'oldEmail' => $request->old('email'),
                'remember' => (bool) $request->old('remember', false),
            ]);
        }

        return view('admin.auth.login');
    }

    /**
     * Proses autentikasi login
     */
    public function login(Request $request): HttpResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:254', 'email'],
            'password' => ['required', 'string', 'max:1024'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $ipKey = 'admin-login:ip:' . hash('sha256', (string) $request->ip());
        $accountKey = 'admin-login:account:' . hash('sha256', Str::lower($credentials['email']) . '|' . $request->ip());
        $retry = max(
            RateLimiter::tooManyAttempts($accountKey, 5) ? RateLimiter::availableIn($accountKey) : 0,
            RateLimiter::tooManyAttempts($ipKey, 30) ? RateLimiter::availableIn($ipKey) : 0,
        );

        if ($retry > 0) {
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$retry} detik.",
            ])->status(429);
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt([...$credentials, 'role' => User::ADMIN_ROLE], $remember)) {
            RateLimiter::clear($accountKey);
            $request->session()->regenerate();

            $redirect = redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');

            return $this->leaveLogin($request, $redirect);
        }

        RateLimiter::hit($accountKey, 60);
        RateLimiter::hit($ipKey, 60);

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    private function leaveLogin(Request $request, RedirectResponse $redirect): HttpResponse
    {
        // Login and the admin area have separate Blade documents and body classes.
        return $request->header('X-Inertia') ? Inertia::location($redirect) : $redirect;
    }

    /**
     * Keluar dari sesi login admin
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar.');
    }
}
