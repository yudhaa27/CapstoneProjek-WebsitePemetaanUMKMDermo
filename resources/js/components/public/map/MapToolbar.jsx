import { MapLegend } from './MapResults';

function closeOnEscape(event) {
    if (event.key !== 'Escape') return;
    const panel = event.target.closest('details[open]');
    if (!panel) return;
    panel.open = false;
    panel.querySelector('summary').focus();
}

export default function MapToolbar({ categories, clusters, filters, items, status, onSearch, onFilter, onZones, onReset }) {
    const filterCount = Number(Boolean(filters.category)) + Number(Boolean(filters.cluster)) + Number(filters.zones);

    return (
        <div onKeyDown={closeOnEscape} id="map-toolbar" className="relative z-20 mt-5 grid grid-cols-2 gap-2 sm:grid-cols-[minmax(0,1fr)_auto_auto]">
            <div className="relative col-span-2 sm:col-span-1">
                <label htmlFor="map-search" className="sr-only">Cari nama atau alamat usaha</label>
                <svg aria-hidden="true" className="pointer-events-none absolute top-3.5 left-3.5 size-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" id="map-search" value={filters.search} onChange={event => onSearch(event.target.value)} placeholder="Cari nama atau alamat usaha"
                    className="min-h-11 w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base placeholder:text-slate-500 focus:border-secondary focus:outline-2 focus:outline-secondary sm:text-sm" />
            </div>

            <details name="map-controls" className="group sm:relative">
                <summary className="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-primary hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-secondary group-open:border-secondary [&::-webkit-details-marker]:hidden">
                    Filter <span id="map-filter-count" className="text-xs font-medium text-secondary" hidden={!filterCount}>{filterCount ? '(' + filterCount + ')' : ''}</span>
                    <span aria-hidden="true" className="ml-auto text-xs group-open:rotate-180">&#9662;</span>
                </summary>
                <div className="absolute inset-x-0 top-full z-10 mt-2 space-y-4 rounded-lg border border-slate-200 bg-white p-4 shadow-md sm:inset-x-auto sm:right-0 sm:w-72">
                    <div>
                        <label htmlFor="map-category" className="mb-1.5 block text-sm font-semibold text-primary">Kategori usaha</label>
                        <select id="map-category" value={filters.category} onChange={event => onFilter('category', event.target.value)} className="min-h-10 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                            <option value="">Semua kategori</option>
                            {categories.map(category => <option key={category.id} value={category.id}>{category.name}</option>)}
                        </select>
                    </div>
                    <div>
                        <label htmlFor="map-cluster" className="mb-1.5 block text-sm font-semibold text-primary">Klaster usaha</label>
                        <select id="map-cluster" value={filters.cluster} onChange={event => onFilter('cluster', event.target.value)} className="min-h-10 w-full rounded-md border border-slate-300 bg-white px-2.5 text-sm focus:outline-2 focus:outline-secondary">
                            <option value="">Semua klaster</option>
                            {clusters.map(cluster => <option key={cluster} value={cluster}>{cluster}</option>)}
                        </select>
                    </div>

                    <label className="flex min-h-9 cursor-pointer items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" id="toggle-cluster-zones" checked={filters.zones} onChange={event => onZones(event.target.checked)} className="size-4 shrink-0 accent-secondary focus-visible:outline-2 focus-visible:outline-secondary" />
                        Tampilkan arsiran klaster
                    </label>

                    <button type="button" id="btn-reset-map" onClick={onReset} className="rounded text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">
                        Reset pencarian dan filter
                    </button>
                </div>
            </details>

            <details name="map-controls" className="group sm:relative">
                <summary className="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-primary hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-secondary group-open:border-secondary [&::-webkit-details-marker]:hidden">
                    Legenda <span aria-hidden="true" className="ml-auto text-xs group-open:rotate-180">&#9662;</span>
                </summary>
                <div className="absolute inset-x-0 top-full z-10 mt-2 rounded-lg border border-slate-200 bg-white p-4 shadow-md sm:inset-x-auto sm:right-0 sm:w-72">
                    <ul id="map-legend" className="space-y-2.5 text-sm text-slate-700">
                        <MapLegend items={items} status={status} />
                    </ul>
                </div>
            </details>
        </div>
    );
}
