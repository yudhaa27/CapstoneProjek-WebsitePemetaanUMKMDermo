import PublicLink from '../../components/public/PublicLink';
import { router } from '@inertiajs/react';
import CatalogCard from '../../components/public/CatalogCard';
import CatalogPagination from '../../components/public/CatalogPagination';
import PublicLayout from '../../layouts/PublicLayout';

function pillClass(active) {
    return active
        ? 'bg-[#1E5AA8] text-white shadow-sm shadow-[#1E5AA8]/25'
        : 'bg-white text-slate-600 border border-[#DCE7F2] hover:border-[#1E5AA8] hover:text-[#1E5AA8]';
}

export default function Catalog({ layout, businesses, categories, categoryTotal, clusters, filters, pagination }) {
    const { urls } = layout;
    const formKey = [filters.search, filters.category, filters.cluster, pagination.currentPage].join('|');

    function applyFilters(event) {
        event.preventDefault();
        const url = new URL(urls.catalog);
        url.search = new URLSearchParams(new FormData(event.currentTarget)).toString();
        router.visit(url.href);
    }

    return (
        <PublicLayout layout={layout}>
            <section className="relative bg-gradient-to-b from-[#EDF5FD] via-[#F6F9FD] to-white border-b border-[#DCE7F2] py-14 lg:py-18 overflow-hidden">

                <div className="absolute inset-0 opacity-[0.035] pointer-events-none" style={{ backgroundImage: "radial-gradient(#0B2A4A 1.5px, transparent 1.5px)", backgroundSize: "24px 24px" }}></div>
                <div className="absolute -top-32 -right-32 w-96 h-96 bg-[#4FA3E0]/15 rounded-full blur-3xl pointer-events-none"></div>
                <div className="absolute -bottom-32 -left-32 w-96 h-96 bg-[#1E5AA8]/10 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                        <div className="max-w-3xl">

                            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#DCE8F5] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-3 shadow-xs">
                                <span className="w-2 h-2 rounded-full bg-[#1E5AA8] animate-pulse"></span>
                                <span>Direktori Resmi Pelaku Usaha Kelurahan Dermo</span>
                            </div>

                            <h1 className="font-serif-title text-3xl sm:text-4xl lg:text-[44px] font-bold text-[#0B2A4A] tracking-tight leading-[1.18]">
                                Katalog & Direktori Potensi UMKM
                            </h1>

                            <p className="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed max-w-2xl">
                                Jelajahi keaslian produk batik tulis adiluhung, cita rasa olahan pangan khas, dan inovasi kriya tangan dari sentra unit usaha warga Kelurahan Dermo yang terintegrasi secara geospasial.
                            </p>
                        </div>

                        <div className="flex-shrink-0">
                            <a href={urls.map} className="inline-flex items-center gap-3 px-5 py-3 rounded-2xl bg-white border border-[#DCE7F2] hover:border-[#1E5AA8] shadow-sm hover:shadow-md hover:-translate-y-0.5 text-[#0B2A4A] group transition-all">
                                <div className="w-10 h-10 rounded-xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold group-hover:bg-[#1E5AA8] group-hover:text-white transition-colors">
                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                </div>
                                <div>
                                    <span className="text-xs font-bold text-[#0B2A4A] block">Buka Peta Interaktif (GIS)</span>
                                    <span className="text-[11px] text-slate-500 block">Jelajahi persebaran spasial & klaster &rarr;</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div className="mt-8 pt-6 border-t border-[#DCE7F2]/80 flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                        <PublicLink group="catalog" href={filters.withoutCategory}
                            className={"px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all " + pillClass(filters.allCategories)}>
                            Semua Kategori ({categoryTotal})
                        </PublicLink>
                        {categories.map(cat => (
                            <PublicLink group="catalog" href={cat.url} key={cat.id}
                                className={"px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all " + pillClass(filters.category === cat.id)}>
                                {cat.name} ({cat.count})
                            </PublicLink>
                        ))}
                    </div>
                </div>
            </section>

            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
                <div className="bg-white p-5 rounded-2xl border border-[#DCE7F2] shadow-[0_10px_30px_rgba(11,42,74,0.06)]">
                    <form key={formKey} onSubmit={applyFilters} method="GET" action={urls.catalog} className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">

                        <div className="lg:col-span-4">
                            <label htmlFor="search" className="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Usaha / Produk</label>
                            <div className="relative">
                                <input type="text" name="search" id="search" defaultValue={filters.search} placeholder="Ketik nama UMKM, produk, atau alamat..."
                                    className="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition" />
                                <svg className="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        <div className="lg:col-span-3">
                            <label htmlFor="category" className="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori Usaha</label>
                            <select name="category" id="category" defaultValue={filters.category ?? ''}
                                className="w-full h-11 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                                <option value="">Semua Kategori</option>
                                {categories.map(cat => (
                                    <option key={cat.id} value={cat.id}>
                                        {cat.name}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div className="lg:col-span-3">
                            <label htmlFor="cluster" className="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                                Klaster K-Modes
                            </label>
                            <select name="cluster" id="cluster" defaultValue={filters.cluster}
                                className="w-full h-11 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] focus:bg-white transition">
                                <option value="">Semua Klaster</option>
                                {clusters.map(cluster => (
                                    <option key={cluster} value={cluster}>
                                        {cluster}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div className="lg:col-span-2 flex items-end gap-2">
                            <button type="submit" className="flex-1 h-11 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#1E5AA8]/20 flex items-center justify-center gap-1.5 transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                                <span>Filter</span>
                            </button>

                            {filters.active && (
                                <PublicLink group="catalog" href={urls.catalog} title="Hapus Filter"
                                    className="h-11 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 flex items-center justify-center text-xs font-semibold transition">
                                    Reset
                                </PublicLink>
                            )}
                        </div>
                    </form>

                    {filters.active && (
                        <div className="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                            <span className="text-slate-400 font-semibold">Filter aktif:</span>

                            {Boolean(filters.search) && filters.search !== '0' && (
                                <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] font-medium border border-[#DCE7F2]">
                                    Kata kunci: "<strong>{filters.search}</strong>"
                                    <PublicLink group="catalog" href={filters.withoutSearch} className="hover:text-red-500 font-bold ml-1">&times;</PublicLink>
                                </span>
                            )}

                            {filters.categoryName && (
                                <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] font-medium border border-[#DCE7F2]">
                                    Kategori: <strong>{filters.categoryName}</strong>
                                    <PublicLink group="catalog" href={filters.withoutCategory} className="hover:text-red-500 font-bold ml-1">&times;</PublicLink>
                                </span>
                            )}

                            {Boolean(filters.cluster) && filters.cluster !== '0' && (
                                <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium border border-emerald-200">
                                    Klaster: <strong>{filters.cluster}</strong>
                                    <PublicLink group="catalog" href={filters.withoutCluster} className="hover:text-red-500 font-bold ml-1">&times;</PublicLink>
                                </span>
                            )}

                            <PublicLink group="catalog" href={urls.catalog} className="text-[#1E5AA8] hover:underline font-bold text-xs ml-auto">
                                Hapus Semua Filter
                            </PublicLink>
                        </div>
                    )}
                </div>
            </section>

            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

                <div className="flex items-center justify-between mb-8 pb-3 border-b border-slate-200/80">
                    <p className="text-xs sm:text-sm text-slate-500">
                        Menemukan <span className="font-extrabold text-[#0B2A4A]">{pagination.total}</span> unit usaha terdaftar di Kelurahan Dermo
                    </p>

                    <span className="text-xs text-slate-400 hidden sm:inline">
                        Halaman {pagination.currentPage} dari {pagination.lastPage}
                    </span>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    {businesses.length ? businesses.map(business => <CatalogCard key={business.id} business={business} />) : (

                        <div className="col-span-full py-20 px-4 text-center bg-white rounded-3xl border border-[#DCE7F2] shadow-sm">
                            <div className="w-16 h-16 rounded-3xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center mx-auto mb-4 font-bold">
                                <svg className="w-8 h-8 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 className="font-serif-title text-2xl font-bold text-[#0B2A4A]">Tidak Ada UMKM Ditemukan</h3>
                            <p className="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-md mx-auto leading-relaxed">
                                Kami tidak menemukan unit usaha yang cocok dengan kriteria pencarian atau filter yang Anda pilih.
                            </p>
                            <div className="mt-6 flex items-center justify-center gap-3">
                                <PublicLink group="catalog" href={urls.catalog}
                                    className="px-5 py-2.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold shadow-md shadow-[#1E5AA8]/20 transition">
                                    Reset Semua Filter
                                </PublicLink>
                                <a href={urls.map}
                                    className="px-5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                    Buka Peta Spasial
                                </a>
                            </div>
                        </div>
                    )}
                </div>

                {pagination.hasPages && (
                    <div className="mt-14 pt-6 border-t border-slate-200/80">
                        <CatalogPagination pagination={pagination} />
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
