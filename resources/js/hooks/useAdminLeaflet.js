import { useEffect, useRef } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

const icon = L.icon({
    iconUrl, iconRetinaUrl, shadowUrl,
    iconSize: [25, 41], iconAnchor: [12, 41],
    popupAnchor: [1, -34], tooltipAnchor: [16, -28],
    shadowSize: [41, 41],
});

export default function useAdminLeaflet(containerRef, { latitude, longitude, zoom, onCoordinates, name, address }) {
    const instance = useRef(null);
    const onCoordinatesRef = useRef(onCoordinates);
    onCoordinatesRef.current = onCoordinates;
    const draggable = Boolean(onCoordinates);

    useEffect(() => {
        const container = containerRef.current;
        if (!container) return;

        const map = L.map(container).setView([latitude, longitude], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        const marker = L.marker([latitude, longitude], { draggable, icon }).addTo(map);
        instance.current = { map, marker };
        const select = ({ lat, lng }) => onCoordinatesRef.current?.(lat, lng);
        const onClick = ({ latlng }) => {
            marker.setLatLng(latlng);
            select(latlng);
        };
        const onDrag = () => select(marker.getLatLng());
        if (draggable) {
            map.on('click', onClick);
            marker.on('dragend', onDrag);
        } else {
            const popup = document.createElement('div');
            const label = document.createElement('b');
            label.textContent = name;
            popup.append(label, document.createElement('br'), document.createTextNode(address ?? ''));
            marker.bindPopup(popup).openPopup();
        }

        const observer = new ResizeObserver(() => map.invalidateSize());
        observer.observe(container);
        return () => {
            instance.current = null;
            observer.disconnect();
            marker.off('dragend', onDrag).unbindPopup();
            map.off('click', onClick).remove();
            L.DomEvent.off(container);
        };
    }, [address, containerRef, draggable, latitude, longitude, name, zoom]);

    return (point, targetZoom) => {
        instance.current?.marker.setLatLng(point);
        instance.current?.map.setView(point, targetZoom);
    };
}
