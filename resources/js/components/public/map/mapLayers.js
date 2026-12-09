function escapeHtml(value) {
    const entities = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
    return String(value ?? '').replace(/[&<>"']/g, character => entities[character]);
}

// Convex Hull calculation function (Monotone Chain)
function getConvexHull(points) {
    if (points.length < 3) return points;
    const sorted = points.slice().sort((a, b) => a[0] === b[0] ? a[1] - b[1] : a[0] - b[0]);
    const crossProduct = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);

    const lower = [];
    for (const p of sorted) {
        while (lower.length >= 2 && crossProduct(lower[lower.length - 2], lower[lower.length - 1], p) <= 0) {
            lower.pop();
        }
        lower.push(p);
    }

    const upper = [];
    for (let i = sorted.length - 1; i >= 0; i--) {
        const p = sorted[i];
        while (upper.length >= 2 && crossProduct(upper[upper.length - 2], upper[upper.length - 1], p) <= 0) {
            upper.pop();
        }
        upper.push(p);
    }

    lower.pop();
    upper.pop();
    return lower.concat(upper);
}

// Expand convex hull slightly outward so markers sit comfortably inside
function expandPolygon(coords, paddingMeters = 80) {
    if (coords.length < 3) return coords;
    const latOffset = paddingMeters / 111320;
    const lngOffset = paddingMeters / (111320 * Math.cos(-7.8038 * Math.PI / 180));

    const centerLat = coords.reduce((acc, c) => acc + c[0], 0) / coords.length;
    const centerLng = coords.reduce((acc, c) => acc + c[1], 0) / coords.length;

    return coords.map(c => {
        const dLat = c[0] - centerLat;
        const dLng = c[1] - centerLng;
        const dist = Math.sqrt(dLat * dLat + dLng * dLng) || 1;
        return [
            c[0] + (dLat / dist) * latOffset,
            c[1] + (dLng / dist) * lngOffset
        ];
    });
}

// Render visual cluster sectors / ranges
export function drawClusterZones(L, zonesLayer, items, visible) {
    zonesLayer.clearLayers();
    if (!visible) return;

    const groups = new Map();
    items.forEach(item => {
        if (!item.cluster_label) return;
        if (!groups.has(item.cluster_label)) {
            groups.set(item.cluster_label, []);
        }
        groups.get(item.cluster_label).push(item);
    });

    groups.forEach((clusterItems, label) => {
        const theme = getClusterTheme(label);
        const points = clusterItems.map(it => [it.lat, it.lng]);

        if (points.length >= 3) {
            const hull = getConvexHull(points);
            const paddedHull = expandPolygon(hull, 90);

            const polygon = L.polygon(paddedHull, {
                color: theme.bg,
                weight: 2,
                dashArray: '6, 6',
                fillColor: theme.bg,
                fillOpacity: 0.16,
                smoothFactor: 1.5
            }).addTo(zonesLayer);

            polygon.bindTooltip(`
                <div class="px-2 py-1 text-xs">
                    <span class="font-bold text-slate-900 block">${escapeHtml(label)}</span>
                    <span class="text-[10px] text-slate-500 block">Sebaran ${clusterItems.length} lokasi</span>
                </div>
            `, { sticky: true, opacity: 0.95 });

            // Add soft circle buffer around individual points
            clusterItems.forEach(it => {
                L.circle([it.lat, it.lng], {
                    radius: 120,
                    color: theme.bg,
                    weight: 1,
                    fillColor: theme.bg,
                    fillOpacity: 0.1
                }).addTo(zonesLayer);
            });
        } else {
            // For 1 or 2 points, draw circle buffer range
            clusterItems.forEach(it => {
                const circle = L.circle([it.lat, it.lng], {
                    radius: 200,
                    color: theme.bg,
                    weight: 2,
                    dashArray: '4, 4',
                    fillColor: theme.bg,
                    fillOpacity: 0.15
                }).addTo(zonesLayer);

                circle.bindTooltip(`
                    <div class="px-2 py-1 text-xs">
                        <span class="font-bold text-slate-900 block">${escapeHtml(label)}</span>
                    </div>
                `, { sticky: true, opacity: 0.95 });
            });

            // If 2 points, connect them with a corridor line
            if (points.length === 2) {
                L.polyline(points, {
                    color: theme.bg,
                    weight: 2,
                    dashArray: '6, 6',
                    opacity: 0.6
                }).addTo(zonesLayer);
            }
        }
    });
}

export function getClusterTheme(label) {
    if (!label) return { bg: '#526174', tag: 'C0' };
    const number = /^Klaster\s+(\d+)\b/i.exec(label)?.[1];
    const colors = { 1: '#1E5AA8', 2: '#0B2A4A', 3: '#047857' };
    return { bg: colors[number] ?? '#935416', tag: number ? `C${number}` : 'CK' };
}

export function createPinIcon(L, clusterLabel) {
    const theme = getClusterTheme(clusterLabel);
    return L.divIcon({
        className: 'custom-cluster-pin',
        html: `
            <span class="grid size-7 place-items-center rounded-full border-2 border-white text-[10px] font-bold text-white shadow-sm" style="background-color: ${theme.bg}">${theme.tag}</span>
        `,
        iconSize: [28, 28],
        iconAnchor: [14, 14],
        popupAnchor: [0, -12]
    });
}

export function markerPopup(item) {
    return `
        <div class="w-52 max-w-full px-1 text-slate-700">
            <div class="text-xs text-slate-600">${escapeHtml(item.category)}</div>
            <h3 class="mt-1 text-base leading-tight font-bold text-primary">${escapeHtml(item.name)}</h3>
            <div class="mt-1.5 text-xs leading-relaxed">${escapeHtml(item.address)}</div>
            <dl class="mt-3 space-y-1 border-t border-slate-200 pt-2 text-xs">
                <div class="flex justify-between gap-2"><dt>Klaster</dt><dd class="text-right font-semibold">${escapeHtml(item.cluster_label || 'Belum dikelompokkan')}</dd></div>
                <div class="flex justify-between gap-2"><dt>Pasar</dt><dd class="text-right font-semibold">${escapeHtml(item.market_reach_label || '—')}</dd></div>
                <div class="flex justify-between gap-2"><dt>Layanan</dt><dd class="text-right font-semibold">${escapeHtml(item.service_type_label || '—')}</dd></div>
                <div class="flex justify-between gap-2"><dt>Legalitas</dt><dd class="text-right font-semibold">${escapeHtml(item.business_legality_label || '—')}</dd></div>
            </dl>
            ${item.phone ? `<div class="mt-2 text-xs">${escapeHtml(item.phone)}</div>` : ''}
            <a href="${escapeHtml(item.detail_url)}" class="mt-2 inline-flex min-h-9 items-center font-semibold text-secondary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-secondary">Detail UMKM &rarr;</a>
        </div>
    `;
}
