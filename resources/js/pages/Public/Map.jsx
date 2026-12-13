import { useRef } from 'react';
import MapResults from '../../components/public/map/MapResults';
import MapToolbar from '../../components/public/map/MapToolbar';
import useMainUmkmMap from '../../hooks/useMainUmkmMap';
import PublicLayout from '../../layouts/PublicLayout';
import '../../components/public/map/main-map.css';

function jumpTo(target) {
    target?.focus({ preventScroll: true });
    target?.scrollIntoView({ block: 'start', behavior: 'instant' });
}

export default function Map({ layout, categories, clusters, mapDataUrl }) {
    const mapRef = useRef(null);
    const resultsTitleRef = useRef(null);
    const { items, status, isLoading, selection, filters, onSearch, onFilter, onZones, onReset, onRetry, onSelect } = useMainUmkmMap(mapRef, mapDataUrl);
    const unavailable = status === 'unavailable';
    const hasResultFilters = Boolean(filters.search.trim() || filters.category || filters.cluster);

    return (
        <PublicLayout layout={layout}>
            <section className="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8" aria-labelledby="map-title">
                <header>
                    <h1 id="map-title" className="font-serif-title text-3xl font-bold leading-tight tracking-tight text-primary sm:text-4xl">Peta UMKM Dermo</h1>
                    <p className="mt-1.5 text-sm leading-relaxed text-slate-600">Cari usaha berdasarkan nama atau alamat, lalu pilih penanda untuk melihat detailnya.</p>
                </header>

                <MapToolbar
                    categories={categories}
                    clusters={clusters}
                    filters={filters}
                    items={items}
                    status={status}
                    isLoading={isLoading}
                    hasResultFilters={hasResultFilters}
                    onSearch={onSearch}
                    onFilter={onFilter}
                    onZones={onZones}
                    onReset={onReset}
                    onJumpToResults={() => jumpTo(resultsTitleRef.current)}
                />

                <div className="mt-3 grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:grid-cols-[minmax(0,1fr)_21rem] lg:grid-rows-[clamp(28rem,65svh,44rem)]">
                    <div className="relative isolate h-[48svh] min-h-72 bg-slate-100 lg:h-auto lg:min-h-0">
                        <div
                            ref={mapRef}
                            id="full-map"
                            className={'h-full w-full scroll-mt-24 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary' + (unavailable ? ' grid place-items-center p-4 text-center text-sm text-slate-600' : '')}
                            tabIndex={-1}
                            role="region"
                            aria-label="Peta lokasi UMKM"
                        >
                            {unavailable ? 'Peta belum bisa dimuat. Coba muat ulang halaman.' : null}
                        </div>
                    </div>
                    <MapResults
                        titleRef={resultsTitleRef}
                        items={items}
                        status={status}
                        isLoading={isLoading}
                        hasResultFilters={hasResultFilters}
                        selection={selection}
                        onSelect={onSelect}
                        onRetry={onRetry}
                        onJumpToMap={() => jumpTo(mapRef.current)}
                    />
                </div>
            </section>
        </PublicLayout>
    );
}
