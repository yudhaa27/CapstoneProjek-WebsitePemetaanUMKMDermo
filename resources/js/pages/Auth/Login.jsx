import { useForm } from '@inertiajs/react';
import { useState } from 'react';
import useGuardedSubmission from '../../hooks/useGuardedSubmission';

export default function Login({ logoUrl, loginUrl, homeUrl, csrfToken, info, oldEmail, remember }) {
    const [visible, setVisible] = useState(false);
    const form = useForm({ email: typeof oldEmail === 'string' ? oldEmail : '', password: '', remember });
    const submit = useGuardedSubmission();

    function handleSubmit(event) {
        event.preventDefault();
        submit(form.post, loginUrl, {
            onError: () => {
                form.reset('password');
                setVisible(false);
            },
        });
    }

    return (
    <main className="mx-auto flex min-h-dvh max-w-lg items-center justify-center px-4 py-8 sm:px-6 sm:py-12">
            <section className="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg shadow-primary/5" aria-labelledby="login-title">
                <header className="flex items-center gap-4 border-b border-[#e7d6a4] bg-[#0B2A4A] px-6 py-5 sm:px-8">
                    <img src={logoUrl} alt="Logo Dermo Bercahaya" width="500" height="500" className="size-18 shrink-0 object-contain sm:size-20" />
                    <div>
                        <p className="text-base font-bold text-white">SIG UMKM Dermo</p>
                        <p className="mt-1 text-sm text-white">Kelurahan Dermo</p>
                    </div>
                </header>

                <div className="px-6 py-6 sm:px-8 sm:py-8">
                    <h1 id="login-title" className="text-2xl leading-tight font-bold tracking-tight text-primary sm:text-[1.75rem]">Masuk sebagai pengelola</h1>
                    <p className="mt-2 text-sm leading-relaxed text-slate-600">Gunakan akun pengelola untuk mengakses dashboard.</p>

                    {info && (
                        <p role="status" className="mt-5 rounded-lg bg-sky-100 px-3 py-2.5 text-sm text-primary">
                            {info}
                        </p>
                    )}

                    <form action={loginUrl} onSubmit={handleSubmit} method="POST" className="mt-6">
                        <input type="hidden" name="_token" value={csrfToken} />

                        <div>
                            <label htmlFor="email" className="mb-1.5 block text-sm font-semibold">Alamat email</label>
                            <input type="email" id="email" name="email" value={form.data.email} onChange={event => form.setData('email', event.target.value)} required autoComplete="username"
                                aria-invalid={Boolean(form.errors.email)} aria-describedby={form.errors.email ? 'email-error' : undefined}
                                className="min-h-11 w-full rounded-xl border border-slate-400 bg-white px-3.5 py-2 text-base text-slate-900 focus:border-secondary focus:outline-2 focus:outline-secondary aria-invalid:border-red-600" />
                            {form.errors.email && (
                                <p id="email-error" role="alert" className="mt-1.5 text-sm text-red-700">{form.errors.email}</p>
                            )}
                        </div>

                        <div className="mt-4">
                            <label htmlFor="password" className="mb-1.5 block text-sm font-semibold">Kata sandi</label>
                            <div className="relative">
                                <input type={visible ? 'text' : 'password'} id="password" value={form.data.password} onChange={event => form.setData('password', event.target.value)} name="password" required autoComplete="current-password"
                                    aria-invalid={Boolean(form.errors.password)} aria-describedby={form.errors.password ? 'password-error' : undefined}
                                    className="min-h-11 w-full rounded-xl border border-slate-400 bg-white py-2 pr-32 pl-3.5 text-base text-slate-900 focus:border-secondary focus:outline-2 focus:outline-secondary aria-invalid:border-red-600" />
                                <button type="button" id="password-toggle" onClick={() => setVisible(value => !value)} aria-controls="password"
                                    className="absolute inset-y-0 right-1 rounded-lg px-2.5 text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary">
                                    {visible ? 'Sembunyikan' : 'Tampilkan'}
                                </button>
                            </div>
                            {form.errors.password && (
                                <p id="password-error" role="alert" className="mt-1.5 text-sm text-red-700">{form.errors.password}</p>
                            )}
                        </div>

                        <label className="mt-2 inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="remember" checked={form.data.remember} onChange={event => form.setData('remember', event.target.checked)} className="size-4 accent-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary" />
                            Ingat saya
                        </label>

                        <button type="submit" disabled={form.processing} className="mt-2 min-h-11 w-full rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-secondary focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-secondary">
                            Masuk
                        </button>
                    </form>

                    <a href={homeUrl} className="mt-4 inline-flex min-h-11 items-center gap-2 rounded text-sm font-medium text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-secondary">
                       Kembali ke beranda
                    </a>
                </div>
            </section>
        </main>
    );
}
