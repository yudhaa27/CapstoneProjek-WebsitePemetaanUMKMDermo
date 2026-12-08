import { useRef } from 'react';
import { usePublicLeaflet } from '../../../hooks/usePublicLeaflet';

export default function HomeMap({ images, urls, mapDataUrl }) {
    const mapRef = useRef(null);
    usePublicLeaflet(mapRef, { endpoint: mapDataUrl });

    return (
        <section id="peta-interaktif" className="bg-gradient-to-b from-[#F2F7FC] to-white py-20 border-y border-slate-200/80">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div className="text-center max-w-2xl mx-auto mb-12 anim-fade-up">
                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#DCE8F5] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2 shadow-xs">
                        <span>Sistem Informasi Geografis (SIG)</span>
                    </div>
                    <h2 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">
                        Peta Interaktif Sentra Batik & UMKM Dermo
                    </h2>
                    <p className="text-sm text-slate-500 mt-2">
                        Telusuri persebaran lokasi workshop pengrajin, galeri batik, dan sentra UMKM di seluruh penjuru Desa Dermo secara real-time.
                    </p>
                </div>

                <div className="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 anim-scale-in">

                    <div className="lg:col-span-4 p-5 sm:p-6 border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col justify-between space-y-4">
                        <div className="space-y-4">

                            <div className="relative">
                                <input type="text" id="map-search-input" placeholder="Cari nama pengrajin, galeri, dusun..."
                                    className="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#1E5AA8] focus:bg-white transition" />
                                <svg className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>

                            <div className="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px] font-semibold text-slate-600">
                                <button className="px-3 py-1.5 rounded-full bg-[#1E5AA8] text-white whitespace-nowrap">Semua (58)</button>
                                <button className="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Batik Tulis</button>
                                <button className="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Batik Cap</button>
                                <button className="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 whitespace-nowrap">Pewarna Alam</button>
                            </div>

                            <div className="space-y-2.5 max-h-[360px] overflow-y-auto pr-1">
                                <div className="p-3.5 rounded-2xl bg-[#EAF3FB] border border-blue-200/80 cursor-pointer transition hover:shadow-xs">
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs font-bold text-[#0B2A4A]">Gerai Canting Mas Dermo</span>
                                        <span className="text-[10px] font-semibold text-[#1E5AA8] bg-white px-2 py-0.5 rounded-md shadow-xs">0.3 km</span>
                                    </div>
                                    <p className="text-[11px] text-slate-500 mt-1">Jl. Dermo Permai RT 02 / RW 01</p>
                                    <span className="inline-block mt-2 text-[10px] font-semibold text-[#1E5AA8]">Batik Tulis Sogan • Buka</span>
                                </div>

                                <div className="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs font-bold text-[#0B2A4A]">Batik Tulis Ibu Warsiti</span>
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">0.8 km</span>
                                    </div>
                                    <p className="text-[11px] text-slate-500 mt-1">Dusun Dermo Krajan No. 14</p>
                                    <span className="inline-block mt-2 text-[10px] font-semibold text-slate-600">Canting Tulis Alami • Buka</span>
                                </div>

                                <div className="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs font-bold text-[#0B2A4A]">Batik Sukorejo Asri</span>
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">1.2 km</span>
                                    </div>
                                    <p className="text-[11px] text-slate-500 mt-1">Gg. Melati RT 03 / RW 02</p>
                                    <span className="inline-block mt-2 text-[10px] font-semibold text-slate-600">Batik Cap & Jumputan • Buka</span>
                                </div>

                                <div className="p-3.5 rounded-2xl bg-white border border-slate-200/80 cursor-pointer hover:bg-slate-50 transition">
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs font-bold text-[#0B2A4A]">Pusat Kriya & Oleh-Oleh Dermo</span>
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">1.5 km</span>
                                    </div>
                                    <p className="text-[11px] text-slate-500 mt-1">Jl. Raya Dermo No. 88</p>
                                    <span className="inline-block mt-2 text-[10px] font-semibold text-slate-600">Sentra UMKM Lengkap • Buka</span>
                                </div>
                            </div>
                        </div>

                        <div className="pt-3 border-t border-slate-100">
                            <a href={urls.map} className="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-semibold shadow-xs transition">
                                <span>Buka Peta Mode Layar Penuh</span>
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-8 relative min-h-[460px] bg-slate-100">
                        <div ref={mapRef} id="gis-main-map" className="w-full h-full min-h-[460px]"></div>

                        <div className="absolute top-4 right-4 z-[400] max-w-xs bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-xl hidden sm:block">
                            <div className="flex items-center gap-3">
                                <img src={images["hero-artisan.jpg"]} alt="Gerai Canting Mas" className="w-12 h-12 rounded-xl object-cover" />
                                <div>
                                    <span className="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider block">SPOTLIGHT LOKASI</span>
                                    <h4 className="text-xs font-bold text-[#0B2A4A]">Sentra Batik Ibu Warsiti</h4>
                                    <span className="text-[10px] text-slate-500 block">Dusun Dermo Krajan</span>
                                </div>
                            </div>
                            <div className="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span className="text-emerald-600 font-bold text-[11px]">Buka • 08.00 - 17.00</span>
                                <a href={urls.map} className="text-[#1E5AA8] font-bold text-[11px] hover:underline">Petunjuk Arah &rarr;</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
    );
}
