import { useEffect } from 'react';

function popupFor(item, showLink) {
    const container = document.createElement('div');
    container.className = showLink ? 'p-1 min-w-[180px] text-slate-800' : 'p-1 max-w-xs text-slate-800';
    const fields = [
        ['span', 'text-[10px] font-bold uppercase tracking-wider text-[#1E5AA8]', item.category],
        ['h4', 'font-bold text-sm text-[#0B2A4A] mt-0.5' + (showLink ? ' leading-tight' : ''), item.name],
        ['p', 'text-xs text-slate-500 mt-1', item.address],
    ];

    for (const [tag, className, text] of fields) {
        const element = document.createElement(tag);
        element.className = className;
        element.textContent = text ?? '';
        container.append(element);
    }

    if (showLink) {
        const link = document.createElement('a');
        link.href = item.detail_url;
        link.className = 'mt-2 inline-flex items-center text-xs font-bold text-[#1E5AA8] hover:underline';
        link.textContent = 'Rincian Usaha →';
        container.append(link);
    }

    return container;
}

export function usePublicLeaflet(ref, { endpoint, location }) {
    useEffect(() => {
        const L = window.L;
        if (!L || !ref.current || (!endpoint && !location)) return;

        const center = location ? [location.lat, location.lng] : [-7.8038, 111.9861];
        const map = L.map(ref.current, endpoint ? { scrollWheelZoom: false } : {}).setView(center, endpoint ? 15 : 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        const request = new AbortController();
        if (endpoint) {
            fetch(endpoint, { signal: request.signal })
                .then(response => response.json())
                .then(({ status, data }) => {
                    if (request.signal.aborted || status !== 'success' || !data.length) return;
                    const bounds = data.map(item => {
                        const point = [item.lat, item.lng];
                        L.marker(point).addTo(map).bindPopup(popupFor(item, true));
                        return point;
                    });
                    map.fitBounds(bounds, { padding: [30, 30] });
                })
                .catch(error => {
                    if (!request.signal.aborted) console.error('Gagal memuat titik peta GIS:', error);
                });
        } else {
            const icon = L.divIcon({
                className: 'custom-detail-pin',
                html: '<div style="background-color: #1E5AA8; width: 34px; height: 34px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(11,42,74,0.35); border: 2.5px solid #ffffff;"><span style="transform: rotate(45deg); color: #ffffff; font-size: 11px; font-weight: 800; font-family: sans-serif;">📍</span></div>',
                iconSize: [34, 34],
                iconAnchor: [17, 34],
                popupAnchor: [0, -32],
            });
            L.marker(center, { icon }).addTo(map).bindPopup(popupFor(location, false)).openPopup();
        }

        return () => {
            request.abort();
            map.remove();
        };
    }, [ref, endpoint, location]);
}
