import MapLegend from './MapLegend';

const summaryClass = 'flex min-h-11 cursor-pointer list-none items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 text-sm leading-tight font-semibold text-primary transition-colors hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-secondary group-open:border-secondary motion-reduce:transition-none [&::-webkit-details-marker]:hidden sm:gap-2 sm:px-4';
const panelClass = 'map-toolbar-panel absolute inset-x-0 top-full z-10 mt-2 overflow-y-auto overscroll-contain rounded-xl border border-slate-200 bg-white px-4 pt-4 shadow-md sm:inset-x-auto sm:right-0';

function closeOnEscape(event) {
    if (event.key !== 'Escape') return;
    const panel = event.target.closest('details[open]');
    if (!panel) return;
    event.preventDefault();
    event.stopPropagation();
    panel.open = false;
    panel.querySelector('summary').focus({ preventScroll: true });
}

export default function MapToolbar({ categories, clusters, filters, items, status, isLoading, hasResultFilters, onSearch, onFilter, onZones, onReset, onJumpToResults }) {
    const filterCount = Number(Boolean(filters.category)) + Number(Boolean(filters.cluster));

    return (
        <div onKeyDown={closeOnEscape} id="map-toolbar" className="relative z-20 mt-4 grid grid-cols-[auto_minmax(0,1fr)_minmax(0,1.15fr)] gap-2 sm:mt-5 sm:grid-cols-[minmax(0,1fr)_auto_auto_auto] lg:grid-cols-[minmax(0,1fr)_auto_auto]">
            <div className="relative col-span-full sm:col-span-1">
                <label htmlFor="map-search" className="sr-only">Cari nama atau alamat usaha</label>
                <svg aria-hidden="true" className="pointer-events-none absolute top-3.5 left-3.5 size-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" id="map-search" value={filters.search} onChange={event => onSearch(event.target.value)} placeholder="Cari nama atau alamat usaha"
                    className="min-h-11 w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base placeholder:text-slate-500 focus:border-secondary focus:outline-2 focus:outline-secondary sm:text-sm" />
            </div>

            <details name="map-controls" className="group sm:relative">
                <summary className={summaryClass}>
                    Filter <span id="map-filter-count" className="relative rounded-full bg-neutral-bg px-2 py-0.5 text-xs font-semibold text-secondary" hidden={!filterCount}>{filterCount || ''}<span className="sr-only"> aktif</span></span>
                    <span aria-hidden="true" className="ml-auto text-xs group-open:rotate-180">&#9662;</span>
                </summary>
                <div className={panelClass + ' space-y-4 pb-2 sm:w-72'}>
                    <div>
                        <label htmlFor="map-category" className="mb-1.5 block text-sm font-semibold text-primary">Kategori usaha</label>
                        <select id="map-category" value={filters.category} onChange={event => onFilter('category', event.target.value)} className="min-h-11 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                            <option value="">Semua kategori</option>
                            {categories.map(category => <option key={category.id} value={category.id}>{category.name}</option>)}
                        </select>
                    </div>
                    <div>
                        <label htmlFor="map-cluster" className="mb-1.5 block text-sm font-semibold text-primary">Kelompok usaha (klaster)</label>
                        <select id="map-cluster" value={filters.cluster} onChange={event => onFilter('cluster', event.target.value)} className="min-h-11 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                            <option value="">Semua kelompok</option>
                            {clusters.map(cluster => <option key={cluster} value={cluster}>{cluster}</option>)}
                        </select>
                    </div>

                    <div className="border-t border-slate-200 pt-3">
                        <p className="text-sm font-semibold text-primary">Tampilan peta</p>
                        <label className="flex min-h-11 cursor-pointer items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" id="toggle-cluster-zones" aria-describedby="map-zones-help" checked={filters.zones} onChange={event => onZones(event.target.checked)} className="size-4 shrink-0 accent-secondary focus-visible:outline-2 focus-visible:outline-secondary" />
                            Tampilkan arsiran sebaran usaha
                        </label>
                        <p id="map-zones-help" className="text-xs leading-relaxed text-slate-600">Arsiran menggambarkan sebaran penanda yang tampil, bukan batas wilayah.</p>
                    </div>

                    <button type="button" id="btn-reset-map" onClick={onReset} className="min-h-11 rounded text-left text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">
                        Hapus pencarian dan filter
                    </button>
                </div>
            </details>

            <details name="map-controls" className="group sm:relative">
                <summary className={summaryClass}>
                    Arti penanda <span aria-hidden="true" className="ml-auto text-xs group-open:rotate-180">&#9662;</span>
                </summary>
                <div id="map-legend" role="region" aria-labelledby="map-legend-title" tabIndex={0} className={panelClass + ' pb-4 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary sm:w-80'}>
                    <MapLegend items={items} status={status} isLoading={isLoading} hasResultFilters={hasResultFilters} showZones={filters.zones} />
                </div>
            </details>
            <button type="button" onClick={onJumpToResults} className="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-lg bg-neutral-bg px-2 text-sm leading-tight font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary sm:gap-2 sm:px-3 lg:hidden">
                <span>Lihat daftar UMKM</span> <span aria-hidden="true">&darr;</span>
            </button>
        </div>
    );
}
