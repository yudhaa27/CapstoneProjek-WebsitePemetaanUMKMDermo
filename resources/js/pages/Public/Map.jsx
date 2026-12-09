import { useRef } from 'react';
import MapResults from '../../components/public/map/MapResults';
import MapToolbar from '../../components/public/map/MapToolbar';
import useMainUmkmMap from '../../hooks/useMainUmkmMap';
import PublicLayout from '../../layouts/PublicLayout';

export default function Map({ layout, categories, clusters, mapDataUrl }) {
    const mapRef = useRef(null);
    const { items, status, isLoading, selectedId, filters, onSearch, onFilter, onZones, onReset, onSelect } = useMainUmkmMap(mapRef, mapDataUrl);
    const unavailable = status === 'unavailable';

    return (
        <PublicLayout layout={layout}>
            <section className="mx-auto max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8" aria-labelledby="map-title">
                <header>
                    <h1 id="map-title" className="text-2xl font-bold tracking-tight text-primary sm:text-3xl">Peta Persebaran UMKM</h1>
                    <p className="mt-1.5 text-sm text-slate-600">Temukan lokasi usaha di Kelurahan Dermo.</p>
                </header>

                <MapToolbar
                    categories={categories}
                    clusters={clusters}
                    filters={filters}
                    items={items}
                    status={status}
                    onSearch={onSearch}
                    onFilter={onFilter}
                    onZones={onZones}
                    onReset={onReset}
                />

                <div className="mt-3 grid overflow-hidden rounded-xl border border-slate-200 bg-white lg:grid-cols-[minmax(0,1fr)_21rem] lg:grid-rows-[clamp(28rem,65svh,44rem)]">
                    <div className="relative isolate h-[48svh] min-h-72 bg-slate-100 lg:h-auto lg:min-h-0">
                        <div
                            ref={mapRef}
                            id="full-map"
                            className={'h-full w-full scroll-mt-24' + (unavailable ? ' grid place-items-center p-4 text-center text-sm text-slate-600' : '')}
                            role="region"
                            aria-label="Peta lokasi UMKM"
                        >
                            {unavailable ? 'Peta belum bisa dimuat. Coba muat ulang halaman.' : null}
                        </div>
                    </div>
                    <MapResults items={items} status={status} isLoading={isLoading} selectedId={selectedId} onSelect={onSelect} />
                </div>
            </section>
        </PublicLayout>
    );
}
