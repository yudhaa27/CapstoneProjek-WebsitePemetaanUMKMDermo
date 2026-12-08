import AdminSidebar from '../components/admin/AdminSidebar';
import useAdminLayout from '../hooks/useAdminLayout';

export default function AdminLayout({ children }) {
    const { links, user, logoUrl, csrfToken, success, error, validationErrors, title, heading, section } = useAdminLayout();

    return (
        <>
            <Head title={(title ?? 'Dashboard Pengelola') + ' - SIG Pemetaan UMKM Dermo'} />
            <AdminSidebar links={links} user={user} logoUrl={logoUrl} csrfToken={csrfToken} section={section} />
            <div className="flex-1 flex flex-col min-w-0 overflow-y-auto">
                {/* Topbar */}
                <header className="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-40">
                    <h1 className="text-lg font-bold text-slate-800">
                        {heading ?? 'Ringkasan Sistem & Statistik'}
                    </h1>

                    <div className="flex items-center gap-3">
                        <AdminLink href={links.create} className="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah UMKM
                        </AdminLink>
                    </div>
                </header>

                {/* Flash Messages */}
                <div className="px-6 pt-6">
                    {success && (
                        <div className="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm mb-4">
                            <svg className="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7"/></svg>
                            <p className="text-sm font-medium">{success}</p>
                        </div>
                    )}

                    {error && (
                        <div className="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center gap-3 shadow-sm mb-4">
                            <svg className="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p className="text-sm font-medium">{error}</p>
                        </div>
                    )}

                    {validationErrors.length > 0 && (
                        <div className="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm mb-4">
                            <p className="text-sm font-semibold mb-1">Harap periksa kembali input Anda:</p>
                            <ul className="list-disc list-inside text-xs space-y-0.5 text-amber-800">
                                {validationErrors.map((message, index) => <li key={index}>{message}</li>)}
                            </ul>
                        </div>
                    )}
                </div>

                {/* Body Content */}
                <main className="flex-1 p-6">
                    {children}
                </main>
            </div>
        </>
    );
}
import { Head } from '@inertiajs/react';
import AdminLink from '../components/admin/AdminLink';
