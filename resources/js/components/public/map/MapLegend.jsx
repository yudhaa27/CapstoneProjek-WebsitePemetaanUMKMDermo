import { ClusterBadge } from './MapResults';

function LegendEntry({ label, count, children }) {
    return (
        <div className="flex min-w-0 items-start gap-2.5">
            <ClusterBadge label={label} announce className="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full border-2 border-white text-[10px] font-bold text-white shadow-sm" />
            <div className="min-w-0 wrap-anywhere">
                <p className="text-sm leading-snug font-semibold text-primary">{label || 'Belum dikelompokkan'}</p>
                <p className="mt-0.5 text-xs text-slate-600">{count} lokasi tampil</p>
                {children}
            </div>
        </div>
    );
}

export default function MapLegend({ items, status, isLoading, hasResultFilters, showZones }) {
    const counts = new Map();
    for (const item of items) {
        const label = item.cluster_label || '';
        counts.set(label, (counts.get(label) ?? 0) + 1);
    }
    const groups = [...counts.keys()].filter(Boolean).sort((a, b) => a.localeCompare(b, 'id', { numeric: true }));
    const unclustered = counts.get('') ?? 0;
    const emptyMessage = hasResultFilters
        ? 'Tidak ada usaha yang cocok dengan pencarian atau filter.'
        : 'Belum ada lokasi usaha yang terpetakan.';
    const feedback = status === 'initial' ? 'Memuat penanda peta…'
        : isLoading ? 'Memperbarui penanda peta…'
        : status === 'unavailable' ? 'Peta tidak tersedia.'
        : status === 'error' ? 'Lokasi usaha belum bisa dimuat.'
        : items.length === 0 ? emptyMessage : '';

    return (
        <>
            <h2 id="map-legend-title" className="text-sm font-bold text-primary">Kelompok usaha</h2>
            <p role="status" className={feedback ? 'mt-2 text-sm text-slate-600' : 'sr-only'}>{feedback}</p>
            {groups.length > 0 && (
                <ul aria-labelledby="map-legend-title" className="mt-2.5 space-y-2.5">
                    {groups.map(label => <li key={label}><LegendEntry label={label} count={counts.get(label)} /></li>)}
                </ul>
            )}
            {unclustered > 0 && (
                <div className="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                    <LegendEntry count={unclustered}>
                        <p className="mt-1 text-xs leading-relaxed text-slate-600">Belum memiliki hasil pengelompokan.</p>
                    </LegendEntry>
                </div>
            )}
            <div className="mt-3 space-y-2 border-t border-slate-200 pt-3 text-xs leading-relaxed text-slate-600">
                <div className="flex items-start justify-between gap-2">
                    <h3 className="text-sm leading-snug font-semibold text-primary">Arsiran sebaran usaha</h3>
                    <span className="shrink-0 rounded bg-slate-100 px-1.5 font-semibold text-primary">{showZones ? 'Aktif' : 'Nonaktif'}</span>
                </div>
                <p>Arsiran menggambarkan sebaran penanda yang tampil, bukan batas wilayah.</p>
                <p>Kelompok usaha ditentukan berdasarkan kesamaan karakteristik usaha menggunakan metode K-Modes, bukan berdasarkan kedekatan lokasi.</p>
            </div>
        </>
    );
}
