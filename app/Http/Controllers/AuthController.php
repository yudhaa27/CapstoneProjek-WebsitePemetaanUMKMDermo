<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt([...$credentials, 'role' => User::ADMIN_ROLE], $remember)) {
            $request->session()->regenerate();

            $redirect = redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');

            return $this->leaveLogin($request, $redirect);
        }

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
