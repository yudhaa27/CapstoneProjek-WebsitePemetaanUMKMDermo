import { Head, Link } from '@inertiajs/react';
import AdminSidebar from '../components/admin/AdminSidebar';
import useAdminLayout from '../hooks/useAdminLayout';

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';

export default function AdminLayout({ children, title: dashboardTitle, description, showCreateAction = true }) {
    const { links, user, logoUrl, csrfToken, success, error, validationErrors, title, heading, section } = useAdminLayout();
    const pageHeading = dashboardTitle ?? heading ?? 'Ringkasan UMKM';
    const hasMessages = success || error || validationErrors.length > 0;

    return (
        <div className="flex min-h-dvh w-full min-w-0 flex-col lg:flex-row">
            <Head title={(dashboardTitle ?? title ?? 'Dashboard Pengelola') + ' - DERMORA'} />
            <a href="#admin-main" className={'sr-only z-50 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#0B2A4A] focus:not-sr-only focus:fixed focus:top-2 focus:left-2 ' + focus}>
                Lewati ke konten utama
            </a>
            <AdminSidebar links={links} user={user} logoUrl={logoUrl} csrfToken={csrfToken} section={section} />
            <div className="flex min-w-0 flex-1 flex-col">
                <header className="sticky top-0 z-40 border-b border-slate-200 bg-white px-4 py-2 sm:px-6">
                    <div className="flex min-w-0 items-center justify-between gap-2">
                        <h1 className="min-w-0 wrap-anywhere text-lg leading-tight font-bold text-[#0B2A4A] sm:text-xl">{pageHeading}</h1>
                        {showCreateAction && <Link href={links.create}
                            className={'inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg bg-[#1E5AA8] px-2.5 text-xs font-semibold text-white hover:bg-[#164785] motion-safe:transition-colors sm:px-3.5 sm:text-sm ' + focus}>
                            <svg aria-hidden="true" className="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4" /></svg>
                            Tambah UMKM
                        </Link>}
                    </div>
                    {description && <p className="mt-1 pb-1 text-sm leading-relaxed text-slate-600">{description}</p>}
                </header>

                {hasMessages && (
                    <div className="space-y-2.5 px-4 pt-4 sm:px-6">
                        {success && <p role="status" className="wrap-anywhere rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-900">{success}</p>}
                        {error && <p role="alert" className="wrap-anywhere rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-900">{error}</p>}
                        {validationErrors.length > 0 && (
                            <div role="alert" className="wrap-anywhere rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                                <p className="font-semibold">Harap periksa kembali input Anda:</p>
                                <ul className="mt-1 list-inside list-disc space-y-0.5">
                                    {validationErrors.map((message, index) => <li key={index}>{message}</li>)}
                                </ul>
                            </div>
                        )}
                    </div>
                )}

                <main id="admin-main" tabIndex={-1} className="min-w-0 flex-1 scroll-mt-32 px-4 py-4 sm:px-6 sm:py-5">
                    {children}
                </main>
            </div>
        </div>
    );
}
