import { getClusterTheme } from './mapLayers';

function ClusterBadge({ label, className }) {
    const { bg, tag } = getClusterTheme(label);
    return <span aria-hidden="true" className={className} style={{ backgroundColor: bg }}>{tag}</span>;
}

export function MapLegend({ items, status }) {
    const labels = [...new Set(items.map(item => item.cluster_label || ''))];
    labels.sort((a, b) => {
        if (!a) return 1;
        if (!b) return -1;
        return a.localeCompare(b, 'id', { numeric: true });
    });

    if (!labels.length) {
        return <li>{status === 'initial' ? 'Memuat penanda peta…' : 'Belum ada penanda untuk ditampilkan.'}</li>;
    }

    return labels.map(label => (
        <li key={label} className="flex items-start gap-2.5">
            <ClusterBadge label={label} className="grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold text-white" />
            <span className="pt-0.5">
                <span className="sr-only">{getClusterTheme(label).tag}: </span>
                {label || 'Belum dikelompokkan'}
            </span>
        </li>
    ));
}

export default function MapResults({ items, status, isLoading, selectedId, onSelect }) {
    const resultCount = isLoading ? 'Memuat lokasi…' : {
        initial: 'Memuat lokasi…',
        unavailable: 'Peta tidak tersedia',
        error: 'Gagal memuat lokasi',
        ready: items.length + ' lokasi',
    }[status];

    return (
        <aside className="flex min-h-0 min-w-0 flex-col border-t border-slate-200 lg:border-t-0 lg:border-l" aria-labelledby="map-results-title">
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-4">
                <h2 id="map-results-title" className="text-sm font-bold text-primary">Daftar lokasi</h2>
                <p id="marker-count" role="status" className="text-xs text-slate-600">{resultCount}</p>
            </div>
            <div id="umkm-list-container" className="max-h-96 min-h-0 flex-1 divide-y divide-slate-100 overflow-y-auto lg:max-h-none">
                {status === 'error' && (
                    <p className="p-4 text-sm text-slate-600">Data lokasi belum bisa dimuat. Coba lagi lewat menu Filter.</p>
                )}
                {status === 'ready' && items.length === 0 && (
                    <p className="p-4 text-sm text-slate-600">Tidak ada lokasi yang cocok. Ubah pencarian atau filter.</p>
                )}
                {items.map((item, index) => (
                    <button
                        type="button"
                        key={item.id}
                        data-marker-index={index}
                        aria-current={selectedId === item.id ? 'location' : undefined}
                        onClick={() => onSelect(item)}
                        className="flex w-full items-start gap-3 px-4 py-3.5 text-left hover:bg-slate-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary aria-[current=location]:bg-neutral-bg"
                    >
                        <ClusterBadge label={item.cluster_label} className="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold text-white" />
                        <span className="min-w-0 flex-1">
                            <span className="block text-sm font-bold text-primary">{item.name}</span>
                            <span className="mt-0.5 block text-xs text-slate-600">{item.category}</span>
                            <span className="mt-1 block text-xs leading-relaxed text-slate-600">{item.address}</span>
                        </span>
                        <span aria-hidden="true" className="mt-1 text-sm text-secondary">&rarr;</span>
                    </button>
                ))}
            </div>
        </aside>
    );
}
