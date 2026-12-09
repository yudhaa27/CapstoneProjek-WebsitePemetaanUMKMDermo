import { useEffect } from 'react';

import createPublicMapPopup from '../map/publicMapPopup';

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
                        L.marker(point).addTo(map).bindPopup(createPublicMapPopup(item, true));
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
            L.marker(center, { icon }).addTo(map).bindPopup(createPublicMapPopup(location, false)).openPopup();
        }

        return () => {
            request.abort();
            map.remove();
        };
    }, [ref, endpoint, location]);
}
