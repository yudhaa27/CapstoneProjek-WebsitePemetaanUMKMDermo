import { Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import CatalogCard from '../../components/public/CatalogCard';
import CatalogPagination from '../../components/public/CatalogPagination';
import PublicLayout from '../../layouts/PublicLayout';

const scaleLabels = { mikro: 'Mikro', kecil: 'Kecil', menengah: 'Menengah' };
const focusClass = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const motionClass = 'motion-safe:transition-colors';
const fieldClass = 'h-11 w-full min-w-0 rounded-xl border border-slate-300 bg-slate-50 px-3 text-sm text-slate-800 placeholder:text-slate-600 ' + focusClass;
const selectClass = fieldClass + ' max-sm:px-2 max-sm:text-[13px]';
const primaryClass = 'inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E5AA8] px-4 text-sm font-semibold text-white hover:bg-[#164785] ' + focusClass + ' ' + motionClass;
const secondaryClass = 'inline-flex min-h-11 items-center justify-center rounded-xl border border-[#DCE7F2] bg-white px-4 text-sm font-semibold text-[#0B2A4A] hover:border-[#1E5AA8] hover:bg-[#EAF3FB] ' + focusClass + ' ' + motionClass;

function pillClass(active) {
    return 'inline-flex min-h-11 shrink-0 items-center rounded-full border px-3.5 text-xs font-semibold ' + focusClass + ' ' + motionClass + ' ' + (active
        ? 'border-[#1E5AA8] bg-[#1E5AA8] text-white'
        : 'border-[#DCE7F2] bg-white text-slate-700 hover:border-[#1E5AA8] hover:text-[#1E5AA8]');
}

export default function Catalog({ layout, businesses, categories, categoryTotal, clusters, filters, pagination }) {
    const { urls } = layout;
    const { url: pageUrl } = usePage();
    const query = new URL(pageUrl, urls.catalog).searchParams;
    const search = filters.search?.trim() || '';
    const category = query.get('category')?.trim() || '';
    const cluster = filters.cluster?.trim() || '';
    const scale = query.get('scale')?.trim() || '';
    const validScale = Object.hasOwn(scaleLabels, scale);
    const formKey = JSON.stringify([search, category, cluster, scale, pagination.currentPage]);

    const [feedback, setFeedback] = useState('');
    const visitFeedback = {
        onStart: () => setFeedback('loading'),
        onFinish: () => setFeedback(current => current === 'loading' ? '' : current),
        onHttpException: () => {
            setFeedback('error');
            return false;
        },
        onNetworkError: () => {
            setFeedback('error');
            return false;
        },
    };

    function changeQuery(changes = {}) {
        const target = new URL(urls.catalog);
        const next = new URLSearchParams(query);
        next.delete('page');
        for (const [key, value] of query) {
            if (!value.trim()) next.delete(key);
        }
        for (const [key, value] of Object.entries(changes)) {
            if (value) next.set(key, value);
            else next.delete(key);
        }
        target.search = next.toString();
        return target.href;
    }

    function applyFilters(event) {
        event.preventDefault();
        const target = new URL(urls.catalog);
        for (const [key, value] of new FormData(event.currentTarget)) {
            if (value.trim()) target.searchParams.set(key, value.trim());
        }
        router.visit(target.href, { ...visitFeedback, preserveScroll: true });
    }

    const appliedFilters = [
        ['search', 'kata kunci', search],
        ['category', 'kategori', category ? (filters.categoryName ?? category) : ''],
        ['cluster', 'kelompok usaha', cluster],
        ['scale', 'skala usaha', validScale ? scaleLabels[scale] : scale],
    ].filter(([, , value]) => value);
    const hasFilters = appliedFilters.length > 0;
    const outOfRange = pagination.currentPage > pagination.lastPage;
    const noMatches = !outOfRange && hasFilters && businesses.length === 0;
    const pending = feedback === 'loading';

    return (
        <PublicLayout layout={layout}>
            <section className="border-b border-[#DCE7F2] bg-gradient-to-b from-[#EDF5FD] to-white pt-6 pb-4 sm:pt-8 sm:pb-5">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="flex flex-col items-start gap-3 sm:flex-row sm:items-end sm:justify-between sm:gap-6">
                        <div className="min-w-0">
                            <p className="text-xs font-semibold tracking-wide text-[#1E5AA8]">Kelurahan Dermo · Kota Kediri</p>
                            <h1 className="font-serif-title mt-1 text-[length:clamp(1.5rem,7vw,1.875rem)] leading-tight font-bold tracking-tight text-[#0B2A4A] sm:text-4xl">Katalog UMKM Dermo</h1>
                            <p className="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate-600">Kenali usaha lokal Dermo, lihat profilnya, dan temukan lokasinya di peta.</p>
                        </div>
                        <a href={urls.map} className={secondaryClass + ' shrink-0 gap-2'}>
                            <svg aria-hidden="true" className="size-4 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 20l-6 2V6l6-2 6 2 6-2v16l-6 2-6-2zm0 0V4m6 2v16" /></svg>
                            Buka Peta UMKM
                        </a>
                    </div>
                    <nav aria-label="Kategori usaha" className="mt-4 flex items-center gap-2 overflow-x-auto px-1 py-1.5">
                        <Link href={changeQuery({ category: '' })} preserveScroll {...visitFeedback} aria-current={!category ? 'true' : undefined} className={pillClass(!category)}>
                            Semua kategori ({categoryTotal})
                        </Link>
                        {categories.map(cat => {
                            const active = category === String(cat.id);
                            return (
                                <Link href={changeQuery({ category: cat.id })} key={cat.id} preserveScroll {...visitFeedback} aria-current={active ? 'true' : undefined} className={pillClass(active)}>
                                    {cat.name} ({cat.count})
                                </Link>
                            );
                        })}
                    </nav>
                </div>
            </section>

            <section aria-label="Pencarian dan filter usaha" className="mx-auto mt-3 max-w-7xl px-4 sm:mt-4 sm:px-6 lg:px-8">
                <div className="rounded-2xl border border-[#DCE7F2] bg-white p-3.5 shadow-sm sm:p-4">
                    <form key={formKey} onSubmit={applyFilters} method="GET" action={urls.catalog} className="grid grid-cols-2 items-end gap-3 lg:grid-cols-12">
                        {validScale && <input type="hidden" name="scale" value={scale} />}
                        <div className="col-span-2 min-w-0 lg:col-span-4">
                            <label htmlFor="search" className="mb-1 block text-xs font-semibold text-[#0B2A4A]">Cari usaha</label>
                            <div className="relative">
                                <input type="search" name="search" id="search" defaultValue={search} placeholder="Nama usaha, deskripsi, atau alamat" className={fieldClass + ' pl-9'} />
                                <svg aria-hidden="true" className="pointer-events-none absolute top-3.5 left-3 size-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                        </div>
                        <div className="min-w-0 lg:col-span-3">
                            <label htmlFor="category" className="mb-1 block text-xs font-semibold text-[#0B2A4A]">Kategori usaha</label>
                            <select name="category" id="category" defaultValue={filters.category ?? ''} className={selectClass}>
                                <option value="">Semua kategori</option>
                                {categories.map(cat => <option key={cat.id} value={cat.id}>{cat.name}</option>)}
                            </select>
                        </div>
                        <div className="min-w-0 lg:col-span-3">
                            <label htmlFor="cluster" className="mb-1 block text-xs font-semibold text-[#0B2A4A]">Kelompok usaha</label>
                            <select name="cluster" id="cluster" defaultValue={cluster} className={selectClass}>
                                <option value="">Semua kelompok</option>
                                {clusters.map(label => <option key={label} value={label}>{label}</option>)}
                            </select>
                        </div>
                        <button type="submit" disabled={pending} className={primaryClass + ' col-span-2 disabled:opacity-70'}>
                            Terapkan
                        </button>
                    </form>

                    {hasFilters && (
                        <div className="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-3">
                            <span className="text-xs font-semibold text-slate-700">Filter aktif</span>
                            {appliedFilters.map(([key, label, value]) => (
                                <Link key={key} href={changeQuery({ [key]: '' })} preserveScroll {...visitFeedback}
                                    aria-label={'Hapus filter ' + label + ': ' + value}
                                    className={'inline-flex min-h-11 max-w-full min-w-0 items-center gap-2 rounded-xl border border-[#DCE7F2] bg-[#EAF3FB] px-3 py-2 text-xs text-[#0B2A4A] hover:border-[#1E5AA8] ' + focusClass + ' ' + motionClass}>
                                    <span className="min-w-0 wrap-anywhere"><span className="capitalize">{label}</span>: <strong>{value}</strong></span>
                                    <span aria-hidden="true" className="shrink-0 text-base leading-none">×</span>
                                </Link>
                            ))}
                            {!noMatches && (
                                <Link href={urls.catalog} preserveScroll {...visitFeedback} className={secondaryClass + ' ml-auto'}>
                                    Bersihkan filter
                                </Link>
                            )}
                        </div>
                    )}
                </div>
            </section>

            <section aria-label="Hasil katalog UMKM" className="mx-auto max-w-7xl px-4 pt-5 pb-10 sm:px-6 sm:pt-6 lg:px-8">
                <div className="mb-4 flex min-h-9 flex-wrap items-center justify-between gap-x-3 gap-y-1 border-b border-slate-200 pb-2.5 text-sm">
                    <div role="status" className="font-semibold text-[#0B2A4A]">
                        {pending ? 'Memperbarui daftar usaha…' : feedback === 'error'
                            ? <span className="text-red-800">Daftar belum bisa diperbarui. Coba lagi.</span>
                            : pagination.total + ' usaha ditemukan'}
                    </div>
                    {!feedback && pagination.firstItem != null && (
                        <p className="text-xs text-slate-600 sm:text-sm">Menampilkan {pagination.firstItem}–{pagination.lastItem} dari {pagination.total} usaha</p>
                    )}
                </div>

                <div aria-busy={pending}>
                    {outOfRange || businesses.length === 0 ? (
                        <div className="rounded-2xl border border-[#DCE7F2] bg-white px-4 py-10 text-center shadow-sm sm:py-14">
                            <h2 className="font-serif-title text-xl font-bold text-[#0B2A4A] sm:text-2xl">
                                {outOfRange ? 'Halaman katalog tidak tersedia.' : hasFilters ? 'Tidak ada usaha yang cocok.' : 'Belum ada usaha di katalog.'}
                            </h2>
                            <p className="mx-auto mt-2 max-w-md text-sm text-slate-600">
                                {outOfRange ? 'Kembali ke halaman pertama untuk melihat hasil yang tersedia.'
                                    : hasFilters ? 'Coba ubah kata kunci atau filter pencarian.'
                                    : 'Saat ini belum ada profil usaha yang ditampilkan.'}
                            </p>
                            {outOfRange ? (
                                <Link href={changeQuery()} {...visitFeedback} className={primaryClass + ' mt-4'}>Ke halaman pertama</Link>
                            ) : noMatches && (
                                <Link href={urls.catalog} preserveScroll {...visitFeedback} className={primaryClass + ' mt-4'}>Bersihkan filter</Link>
                            )}
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                            {businesses.map((business, index) => <CatalogCard key={business.id} business={business} priority={index === 0} catalogOrigin={pageUrl} />)}
                        </div>
                    )}

                    {!outOfRange && pagination.hasPages && (
                        <div className="mt-7 border-t border-slate-200 pt-4">
                            <CatalogPagination pagination={pagination} visitFeedback={visitFeedback} />
                        </div>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
