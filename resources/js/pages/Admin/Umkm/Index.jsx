import { Link, router } from '@inertiajs/react';
import AdminLayout from '../../../layouts/AdminLayout';
import useAdminLayout from '../../../hooks/useAdminLayout';
import AdminPagination from '../../../components/admin/AdminPagination';
import UmkmDeleteButton from '../../../components/admin/UmkmDeleteButton';
import AdminBusinessPhoto from '../../../components/admin/AdminBusinessPhoto';

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const rowAction = 'inline-flex size-11 items-center justify-center rounded-lg text-[#1E5AA8] hover:bg-[#EAF3FB] ' + focus;

export default function Index({ businesses, categories, filters, pagination }) {
    const { links } = useAdminLayout();
    const viewKey = JSON.stringify([filters.search, filters.category, filters.status, pagination.currentPage]);
    function applyFilters(event) {
        event.preventDefault();
        const url = new URL(links.businesses);
        url.search = new URLSearchParams(new FormData(event.currentTarget)).toString();
        router.visit(url.href);
    }

    return (
        <AdminLayout>
            <div className="space-y-6">

                <div className="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <form method="GET" action={links.businesses} onSubmit={applyFilters} key={viewKey} className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                        <div className="lg:col-span-2">
                            <label htmlFor="search" className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Pencarian</label>
                            <div className="relative">
                                <input type="text" name="search" id="search" defaultValue={filters.search} placeholder="Cari nama UMKM atau alamat..."
                                    className="w-full min-h-11 pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition" />
                                <svg className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        <div>
                            <label htmlFor="category" className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                            <select name="category" id="category" defaultValue={filters.category} className="w-full min-h-11 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                                <option value="">Semua Kategori</option>
                                {categories.map(category => <option key={category.id} value={category.id}>{category.name}</option>)}
                            </select>
                        </div>

                        <div className="flex items-end gap-2">
                            <div className="flex-1">
                                <label htmlFor="status" className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Status</label>
                                <select name="status" id="status" defaultValue={filters.status} className="w-full min-h-11 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                                    <option value="">Semua Status</option>
                                    <option value="published">Terpublikasi</option>
                                    <option value="draft">Draf</option>
                                    <option value="archived">Arsip</option>
                                </select>
                            </div>
                            <button type="submit" className="min-h-11 px-4 py-2 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8] text-white text-sm font-semibold transition">
                                Filter
                            </button>
                            {filters.active && (
                                <Link href={links.businesses} className="grid size-11 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]" aria-label="Bersihkan filter" title="Bersihkan filter">
                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </Link>
                            )}
                        </div>
                    </form>
                </div>

                <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <p id="umkm-scroll-hint" className="border-b border-slate-200 px-4 py-2 text-sm text-slate-600 xl:sr-only">Geser tabel ke samping jika ada kolom yang belum terlihat.</p>
                    <div role="region" aria-label="Daftar UMKM" aria-describedby="umkm-scroll-hint" tabIndex={0} className="overflow-x-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#1E5AA8]">
                        <table className="w-full text-left text-sm text-slate-600">
                            <thead className="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                                <tr>
                                    <th className="px-6 py-4">Usaha & Alamat</th>
                                    <th className="px-6 py-4">Kategori & Produk</th>
                                    <th className="px-6 py-4">Klaster K-Modes</th>
                                    <th className="px-6 py-4">Koordinat Peta</th>
                                    <th className="px-6 py-4">Status</th>
                                    <th className="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {businesses.length ? businesses.map(item => (
                                    <tr key={item.id} className="hover:bg-slate-50/70 transition">

                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-3">
                                                <AdminBusinessPhoto src={item.photoUrl} alt="" fallback={item.initial} className="size-11 shrink-0 rounded-lg border border-slate-200" />
                                                <div className="min-w-0 max-w-72">
                                                    <Link href={item.showUrl} className={'wrap-anywhere font-bold text-slate-900 hover:text-[#1E5AA8] ' + focus}>
                                                        {item.name}
                                                    </Link>
                                                    <p className="wrap-anywhere text-xs text-slate-600">{item.address}</p>
                                                    {item.phone && (
                                                        <span className="text-[11px] text-slate-400">Telp: {item.phone}</span>
                                                    )}
                                                </div>
                                            </div>
                                        </td>

                                        <td className="px-6 py-4">
                                            <div className="space-y-1">
                                                <span className="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                    {item.category ?? 'Umum'}
                                                </span>
                                                {item.productType && (
                                                    <div className="text-[11px] text-[#4A607A] flex items-center gap-1">
                                                        <span className="font-medium">Produk:</span>
                                                        <span className="font-semibold text-slate-800">{item.productType}</span>
                                                    </div>
                                                )}
                                            </div>
                                        </td>

                                        <td className="px-6 py-4 text-xs">
                                            {item.cluster ? (
                                                <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                                    <span className="w-1.5 h-1.5 rounded-full bg-[#1E5AA8]"></span>
                                                    {item.cluster}
                                                </span>
                                            ) : (
                                                <span className="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-amber-50 text-amber-700 text-[11px]">
                                                    Belum Terklaster
                                                </span>
                                            )}
                                            <div className="mt-1 text-[11px] text-[#4A607A]">
                                                {item.marketReach ?? '-'} • {item.serviceType ?? '-'}
                                            </div>
                                        </td>

                                        <td className="px-6 py-4 text-xs font-mono">
                                            {item.location ? (
                                                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                                    <span className="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    {item.coordinateText}
                                                </span>
                                            ) : (
                                                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                                                    <span className="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    Kosong
                                                </span>
                                            )}
                                        </td>

                                        <td className="px-6 py-4">
                                            {item.status === 'published' ? (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                    Publik
                                                </span>
                                            ) : item.status === 'draft' ? (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                    Draf
                                                </span>
                                            ) : (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">
                                                    Arsip
                                                </span>
                                            )}
                                        </td>

                                        <td className="px-6 py-4 text-right">
                                            <div className="inline-flex items-center gap-1">
                                                <Link href={item.showUrl} className={rowAction} aria-label={'Lihat detail UMKM ' + item.name} title="Lihat detail">
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                </Link>
                                                <Link href={item.editUrl} className={rowAction} aria-label={'Edit UMKM ' + item.name} title="Edit data">
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </Link>
                                                <UmkmDeleteButton business={item} />
                                            </div>
                                        </td>
                                    </tr>
                                )) : (
                                    <tr>
                                        <td colSpan="6" className="px-6 py-12 text-center text-slate-400">
                                            <svg className="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <p className="text-sm font-medium text-slate-600">Tidak ada data UMKM yang cocok dengan filter atau pencarian Anda.</p>
                                            <Link href={links.create} className="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-emerald-600 hover:underline">
                                                + Tambah UMKM Baru
                                            </Link>
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>

                    {pagination.hasPages && (
                        <div className="px-6 py-4 border-t border-slate-100 bg-slate-50">
                            <AdminPagination pagination={pagination} />
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
