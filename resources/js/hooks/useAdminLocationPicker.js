import { useEffect, useRef, useState } from 'react';
import useAdminLeaflet from './useAdminLeaflet';
import { DERMO_CENTER } from '../map/dermoCenter';

const coordinatePattern = /^([+-]?\d+(?:\.\d+)?)[,\s]+\s*([+-]?\d+(?:\.\d+)?)$/;

function coordinates(latitude, longitude) {
    if ([latitude, longitude].some(value => value == null || String(value).trim() === '')) return null;
    const point = [Number(latitude), Number(longitude)];
    return point.every(Number.isFinite) && Math.abs(point[0]) <= 90 && Math.abs(point[1]) <= 180 ? point : null;
}

export default function useAdminLocationPicker({ initial, current, setData, resolveUrl, csrfToken }) {
    const mapRef = useRef(null);
    const inputRef = useRef(null);
    const activeRequest = useRef(null);
    const locationAttempt = useRef(0);
    const [feedback, setFeedback] = useState(null);

    function updateCoordinates(lat, lng) {
        cancelPending();
        const point = coordinates(lat, lng);
        if (!point) {
            setFeedback({ message: 'Titik berada di luar rentang koordinat yang valid.', type: 'error' });
            return;
        }
        setData(data => ({ ...data, latitude: point[0].toFixed(6), longitude: point[1].toFixed(6) }));
    }

    const center = coordinates(initial.latitude, initial.longitude) ?? DERMO_CENTER.coordinates;
    const move = useAdminLeaflet(mapRef, {
        latitude: center[0],
        longitude: center[1],
        zoom: DERMO_CENTER.zoom,
        selectedPoint: coordinates(current.latitude, current.longitude),
        onCoordinates: updateCoordinates,
    });

    function cancelPending() {
        activeRequest.current?.abort();
        activeRequest.current = null;
        return ++locationAttempt.current;
    }

    useEffect(() => () => {
        activeRequest.current?.abort();
        locationAttempt.current++;
    }, []);

    const show = (message, type = 'success') => setFeedback({ message, type });

    function apply(lat, lng, source) {
        const point = coordinates(lat, lng);
        if (!point) {
            show('Latitude harus antara −90 dan 90, dan longitude antara −180 dan 180.', 'error');
            return;
        }
        updateCoordinates(...point);
        move(point, 17);
        show('Titik lokasi berhasil diterapkan dari ' + source + ' (' + point.map(value => value.toFixed(6)).join(', ') + ').');
    }

    async function resolve() {
        const input = inputRef.current.value.trim();
        cancelPending();
        if (!input) {
            show('Silakan tempel link Google Maps atau koordinat terlebih dahulu.', 'error');
            return;
        }
        const match = input.match(coordinatePattern);
        if (match) {
            apply(match[1], match[2], 'link/koordinat');
            return;
        }
        if (!['goo.gl', 'maps.app', 'http'].some(fragment => input.includes(fragment))) {
            show('Format tidak dikenali. Pastikan link Google Maps atau koordinat angka valid.', 'error');
            return;
        }

        const request = new AbortController();
        activeRequest.current = request;
        show('Menghubungkan dan mengekstrak koordinat dari link...', 'loading');
        try {
            const response = await fetch(resolveUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ url: input }),
                signal: request.signal,
            });
            const result = await response.json();
            if (request.signal.aborted) return;
            if (result.status === 'success') apply(result.lat, result.lng, 'Google Maps');
            else show(result.message || 'Link tidak dapat dibedah koordinatnya.', 'error');
        } catch {
            if (!request.signal.aborted) show('Gagal menghubungi server untuk membedah link.', 'error');
        } finally {
            if (activeRequest.current === request) activeRequest.current = null;
        }
    }

    function centerOnDermo() {
        cancelPending();
        move(DERMO_CENTER.coordinates, DERMO_CENTER.zoom);
        show('Peta dipusatkan ke Dermo. Koordinat usaha tetap sama.');
    }

    function editCoordinate(event, onChange) {
        cancelPending();
        setFeedback(null);
        onChange(event);
    }

    function useGps() {
        const attempt = cancelPending();
        if (!navigator.geolocation) {
            show('Perangkat atau browser Anda tidak mendukung fitur GPS Geolocation.', 'error');
            return;
        }
        show('Mengambil koordinat GPS dari perangkat Anda...', 'loading');
        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                if (attempt !== locationAttempt.current) return;
                apply(coords.latitude, coords.longitude, 'GPS Perangkat (Akurasi: ±' + Math.round(coords.accuracy || 0) + 'm)');
            },
            error => {
                if (attempt !== locationAttempt.current) return;
                const messages = {
                    1: 'Izin akses lokasi ditolak oleh browser.',
                    2: 'Informasi lokasi tidak tersedia pada perangkat.',
                    3: 'Waktu permintaan lokasi habis.',
                };
                show(messages[error.code] ?? 'Tidak dapat mengambil lokasi GPS.', 'error');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
        );
    }

    return { mapRef, inputRef, feedback, resolve, centerOnDermo, useGps, editCoordinate };
}
