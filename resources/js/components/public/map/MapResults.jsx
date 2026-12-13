import { useEffect, useRef } from 'react';
import { getClusterTheme } from './mapLayers';

const loadError = 'Lokasi usaha belum bisa dimuat.';

function ClusterBadge({ label, className }) {
    const { bg, tag } = getClusterTheme(label);
    return <span aria-hidden="true" className={className} style={{ backgroundColor: bg }}>{tag}</span>;
}

export function MapLegend({ items, status, isLoading }) {
    const labels = [...new Set(items.map(item => item.cluster_label || ''))];
    labels.sort((a, b) => {
        if (!a) return 1;
        if (!b) return -1;
        return a.localeCompare(b, 'id', { numeric: true });
    });

    if (!labels.length) {
        const message = status === 'unavailable' ? 'Peta tidak tersedia.' :
            status === 'initial' || isLoading ? 'Memuat penanda peta…' :
            status === 'error' ? loadError : 'Belum ada penanda untuk ditampilkan.';
        return <li>{message}</li>;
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

export default function MapResults({ titleRef, items, status, isLoading, hasResultFilters, selection, onSelect, onRetry, onJumpToMap }) {
    const listRef = useRef(null);
    const selectedRef = useRef(null);
    const selectedId = selection?.id;
    const showError = status === 'error' && !isLoading;
    const emptyMessage = hasResultFilters
        ? 'Tidak ada usaha yang cocok. Ubah kata kunci atau filter.'
        : 'Belum ada lokasi usaha yang terpetakan.';
    const feedback = isLoading && status !== 'initial' ? 'Memperbarui lokasi…' : {
        initial: 'Memuat lokasi…',
        unavailable: 'Peta tidak tersedia.',
        error: loadError,
        ready: items.length ? items.length + ' lokasi' : emptyMessage,
    }[status];
    const showEmpty = status === 'ready' && !items.length && !isLoading;

    useEffect(() => {
        const list = listRef.current;
        const row = selectedRef.current;
        if (!list || !row) return;

        const bounds = list.getBoundingClientRect();
        const selected = row.getBoundingClientRect();
        if (selected.top < bounds.top) {
            list.scrollTop += selected.top - bounds.top;
        } else if (selected.bottom > bounds.bottom) {
            list.scrollTop += Math.min(selected.top - bounds.top, selected.bottom - bounds.bottom);
        }
    }, [selection]);

    return (
        <aside className="flex min-h-0 min-w-0 flex-col border-t border-slate-200 lg:border-t-0 lg:border-l" aria-labelledby="map-results-title">
            <div className="flex flex-wrap items-center justify-between gap-x-2 border-b border-slate-200 bg-slate-50 px-4 py-2 lg:py-4">
                <div className="py-1">
                    <h2 ref={titleRef} id="map-results-title" tabIndex={-1} className="scroll-mt-24 rounded text-base font-bold text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">Daftar lokasi UMKM</h2>
                    <p id="marker-count" role="status" className={showError || showEmpty ? 'sr-only' : 'mt-0.5 text-xs font-medium text-slate-600'}>{feedback}</p>
                </div>
                <button type="button" onClick={onJumpToMap} className="inline-flex min-h-11 items-center gap-1.5 rounded px-1 text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary lg:hidden">
                    Kembali ke peta <span aria-hidden="true">&uarr;</span>
                </button>
            </div>
            <div ref={listRef} id="umkm-list-container" className="relative max-h-96 min-h-0 flex-1 divide-y divide-slate-100 overflow-y-auto lg:max-h-none">
                {showError && (
                    <div className="px-4 pt-4 pb-2 text-sm text-slate-700">
                        <p aria-hidden="true">{loadError}</p>
                        <button type="button" onClick={() => {
                            titleRef.current?.focus({ preventScroll: true });
                            onRetry();
                        }} className="min-h-11 rounded text-sm font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">
                            Coba lagi
                        </button>
                    </div>
                )}
                {showEmpty && (
                    <p aria-hidden="true" className="p-4 text-sm text-slate-600">{emptyMessage}</p>
                )}
                {items.map((item, index) => (
                    <button
                        type="button"
                        key={item.id}
                        ref={selectedId === item.id ? selectedRef : null}
                        data-marker-index={index}
                        aria-current={selectedId === item.id ? 'location' : undefined}
                        onClick={() => onSelect(item)}
                        className="group flex w-full items-start gap-3 border-l-2 border-transparent py-3.5 pr-4 pl-3.5 text-left transition-colors hover:bg-slate-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-secondary aria-[current=location]:border-l-secondary aria-[current=location]:bg-neutral-bg motion-reduce:transition-none"
                    >
                        <ClusterBadge label={item.cluster_label} className="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full text-[10px] font-bold text-white" />
                        <span className="min-w-0 flex-1 break-words">
                            <span className="sr-only">{getClusterTheme(item.cluster_label).tag}: </span>
                            <span className="block text-sm leading-snug font-bold text-primary">{item.name}</span>
                            <span className="mt-0.5 block text-xs font-semibold text-slate-700">{item.category}</span>
                            <span className="mt-1 block text-xs leading-relaxed text-slate-600">{item.address}</span>
                        </span>
                        <span aria-hidden="true" className="mt-0.5 w-4 text-center text-sm text-secondary">{selectedId === item.id ? '✓' : '→'}</span>
                    </button>
                ))}
            </div>
        </aside>
    );
}
