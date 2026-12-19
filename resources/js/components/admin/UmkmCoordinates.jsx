import useAdminLayout from '../../hooks/useAdminLayout';
import useAdminLocationPicker from '../../hooks/useAdminLocationPicker';
import { DERMO_CENTER } from '../../map/dermoCenter';

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const button = 'min-h-11 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-[#0B2A4A] hover:bg-[#EAF3FB] ' + focus;

export default function UmkmCoordinates({ field, error, initial, current, setData, resolveUrl }) {
    const { csrfToken } = useAdminLayout();
    const { mapRef, inputRef, feedback, resolve, centerOnDermo, useGps, editCoordinate } =
        useAdminLocationPicker({ initial, current, setData, resolveUrl, csrfToken });

    return (
        <div className="space-y-4 rounded-xl border border-slate-200 bg-[#F5FAFF] p-3 sm:p-4">
            <div className="space-y-1.5">
                <label htmlFor="sharelock-input" className="text-sm font-semibold text-slate-800">Tautan lokasi atau koordinat</label>
                <p id="location-hint" className="text-sm text-slate-600">Tempel tautan Google Maps atau masukkan latitude dan longitude. Koordinat boleh dikosongkan.</p>
                <div className="flex flex-col gap-2 sm:flex-row">
                    <input id="sharelock-input" ref={inputRef} aria-describedby="location-hint"
                        placeholder={'Contoh: ' + DERMO_CENTER.coordinates.join(', ')}
                        className={'min-h-11 min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 text-sm ' + focus} />
                    <button type="button" id="btn-parse-sharelock" onClick={resolve} disabled={feedback?.type === 'loading'}
                        className="min-h-11 rounded-lg bg-[#1E5AA8] px-4 text-sm font-semibold text-white hover:bg-[#164785] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8] disabled:opacity-65">
                        Terapkan lokasi
                    </button>
                </div>
            </div>

            <div role="status" aria-live="polite" className={feedback?.type === 'error' ? 'text-sm font-medium text-red-800' : 'text-sm text-slate-700'}>
                {feedback?.message}
            </div>

            <div className="flex flex-wrap gap-2">
                <button type="button" id="btn-get-current-location" onClick={useGps} className={button}>Gunakan GPS perangkat</button>
                <button type="button" id="btn-use-kelurahan" onClick={centerOnDermo} className={button}>Pusatkan peta ke Dermo</button>
            </div>
            <div className="grid gap-4 sm:grid-cols-2">
                {['latitude', 'longitude'].map(key => {
                    const props = field(key);
                    const max = key === 'latitude' ? 90 : 180;
                    return (
                        <div key={key} className="space-y-1.5">
                            <label htmlFor={key} className="text-sm font-semibold capitalize text-slate-800">{key}</label>
                            <input {...props} type="number" step="any" min={-max} max={max}
                                onChange={event => editCoordinate(event, props.onChange)} />
                            {error(key)}
                        </div>
                    );
                })}
            </div>
            <p className="text-sm text-slate-600">Klik peta atau geser penanda untuk menentukan titik lokasi usaha.</p>
            <div id="picker-map" ref={mapRef} role="region" aria-label="Peta pemilihan lokasi usaha"
                className="isolate h-72 w-full overflow-hidden rounded-xl border border-slate-300 sm:h-80" />
        </div>
    );
}
