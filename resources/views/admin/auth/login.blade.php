<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola | SIG UMKM Dermo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kelurahan-dermo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-neutral-bg font-sans text-slate-900 antialiased">
    <main class="mx-auto flex min-h-dvh max-w-lg items-center justify-center px-4 py-8 sm:px-6 sm:py-12">
        <section class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg shadow-primary/5" aria-labelledby="login-title">
            <header class="flex items-center gap-4 border-b border-[#e7d6a4] bg-[#0B2A4A] px-6 py-5 sm:px-8">
                <img src="{{ asset('images/logo-kelurahan-dermo.png') }}" alt="Logo Dermo Bercahaya" width="500" height="500" class="size-18 shrink-0 object-contain sm:size-20">
                <div>
                    <p class="text-base font-bold text-white">SIG UMKM Dermo</p>
                    <p class="mt-1 text-sm text-white">Kelurahan Dermo</p>
                </div>
            </header>

            <div class="px-6 py-6 sm:px-8 sm:py-8">
                <h1 id="login-title" class="text-2xl leading-tight font-bold tracking-tight text-primary sm:text-[1.75rem]">Masuk sebagai pengelola</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Gunakan akun pengelola untuk mengakses dashboard.</p>

                @if(session('info'))
                    <p role="status" class="mt-5 rounded-lg bg-sky-100 px-3 py-2.5 text-sm text-primary">
                        {{ session('info') }}
                    </p>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="mt-6">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold">Alamat email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="min-h-11 w-full rounded-xl border border-slate-400 bg-white px-3.5 py-2 text-base text-slate-900 focus:border-secondary focus:outline-2 focus:outline-secondary aria-invalid:border-red-600">
                        @error('email')
                            <p id="email-error" role="alert" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="password" class="mb-1.5 block text-sm font-semibold">Kata sandi</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                class="min-h-11 w-full rounded-xl border border-slate-400 bg-white py-2 pr-32 pl-3.5 text-base text-slate-900 focus:border-secondary focus:outline-2 focus:outline-secondary aria-invalid:border-red-600">
                            <button type="button" id="password-toggle" hidden aria-controls="password"
                                class="absolute inset-y-0 right-1 rounded-lg px-2.5 text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary">
                                Tampilkan
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" role="alert" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="mt-2 inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="remember" @checked(old('remember')) class="size-4 accent-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                        Ingat saya
                    </label>

                    <button type="submit" class="mt-2 min-h-11 w-full rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-secondary focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-secondary">
                        Masuk
                    </button>
                </form>

                <a href="{{ route('public.home') }}" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded text-sm font-medium text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-secondary">
                   Kembali ke beranda
                </a>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');

        passwordToggle.hidden = false;
        passwordToggle.addEventListener('click', () => {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.textContent = showPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>
</html>
