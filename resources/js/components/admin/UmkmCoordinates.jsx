import useAdminLayout from '../../hooks/useAdminLayout';
import useAdminLocationPicker from '../../hooks/useAdminLocationPicker';

const feedbackStyles = {
    success: 'bg-emerald-50 text-emerald-700 border border-emerald-200',
    loading: 'bg-blue-50 text-blue-700 border border-blue-200',
    error: 'bg-rose-50 text-rose-700 border border-rose-200',
};
const feedbackPrefix = { success: '✓', loading: '⏳', error: '✕' };
const feedbackLabels = { success: 'Berhasil', loading: 'Memproses', error: 'Perhatian' };

export default function UmkmCoordinates({ editing, field, initial, setData, resolveUrl }) {
    const { csrfToken } = useAdminLayout();
    const { mapRef, inputRef, feedback, resolve, centerOnDermo, useGps } = useAdminLocationPicker({ initial, editing, setData, resolveUrl, csrfToken });

    return (
        <div className="border-t border-slate-100 pt-6">
            <div className="flex items-center justify-between mb-3">
                <div>
                    <h3 className="text-sm font-bold text-slate-900">{editing ? 'Perbarui Titik Lokasi Peta' : "Titik Koordinat Lokasi Peta"}</h3>
                    <p className="text-xs text-slate-500">{editing ? 'Perbarui lokasi menggunakan link sharelock, GPS perangkat, atau geser penanda di peta.' : "Pilih lokasi menggunakan link sharelock, GPS perangkat, atau geser penanda di peta."}</p>
                </div>
            </div>

            <div className="mb-4 p-4 rounded-2xl bg-gradient-to-br from-[#F0F7FD] via-white to-[#F8FAFC] border border-[#DCE7F2] shadow-xs space-y-3">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <span className="text-xs font-bold text-[#0B2A4A] flex items-center gap-1.5">
                        <svg className="w-4 h-4 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        Tempel Link Sharelock / Google Maps{editing ? " Baru" : ""}
                    </span>
                    <span className="text-[11px] text-slate-500">Mendukung link share WhatsApp, Google Maps, atau koordinat angka</span>
                </div>

                <div className="flex flex-col sm:flex-row items-stretch gap-2">
                    <div className="relative flex-1">
                        <input type="text" id="sharelock-input" ref={inputRef} placeholder="Tempel link Google Maps atau sharelock di sini... (contoh: https://maps.app.goo.gl/...)"
                            className="w-full h-11 pl-10 pr-3 rounded-xl bg-white border border-[#DCE7F2] text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition" />
                        <svg className="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <button type="button" id="btn-parse-sharelock" onClick={resolve} disabled={feedback?.type === "loading"} className="h-11 px-4 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm transition whitespace-nowrap">
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Terapkan Lokasi</span>
                    </button>
                </div>

                <div id="sharelock-feedback" className={"text-xs px-3 py-2 rounded-xl " + (feedback ? feedbackStyles[feedback.type] : "hidden")}>
                    {feedback && <>{feedbackPrefix[feedback.type]} <b>{feedbackLabels[feedback.type]}:</b> {feedback.message}</>}
                </div>

                <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-[#E2EDF9]">
                    <button type="button" id="btn-get-current-location" onClick={useGps} className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                        <svg className="w-3.5 h-3.5 text-emerald-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>📍 Ambil Titik GPS Saya Saat Ini</span>
                    </button>
                    <button type="button" id="btn-use-kelurahan" onClick={centerOnDermo} className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                        <span>🏛️ Pusatkan ke Dermo</span>
                    </button>
                    <span className="text-[11px] text-slate-400 ml-auto hidden sm:inline">
                        Atau klik/geser penanda langsung pada peta
                    </span>
                </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label htmlFor="latitude" className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Latitude</label>
                    <input type="number" step="any" name="latitude" id="latitude" {...field('latitude')}
                        className="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition" />
                </div>
                <div>
                    <label htmlFor="longitude" className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Longitude</label>
                    <input type="number" step="any" name="longitude" id="longitude" {...field('longitude')}
                        className="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1E5AA8] transition" />
                </div>
            </div>

            <div id="picker-map" ref={mapRef} className="w-full h-80 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
        </div>
    );
}
