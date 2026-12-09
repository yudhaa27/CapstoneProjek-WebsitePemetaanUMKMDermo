import { useRef } from 'react';
import { usePublicLeaflet } from '../../../hooks/usePublicLeaflet';

export default function HomeMap({ images, urls, mapDataUrl }) {
    const mapRef = useRef(null);
    usePublicLeaflet(mapRef, { endpoint: mapDataUrl });

    return (
        <section id="peta-interaktif" className="bg-gradient-to-b from-[#F2F7FC] to-white py-20 border-y border-slate-200/80">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center max-w-2xl mx-auto mb-10 anim-fade-up">
                    <span className="inline-flex px-3 py-1 rounded-full bg-white border border-[#DCE8F5] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2 shadow-xs">
                        Pratinjau peta
                    </span>
                    <h2 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">Peta UMKM Dermo</h2>
                    <p className="text-sm text-slate-600 mt-2">
                        Lihat lokasi usaha yang terpetakan di Kelurahan Dermo.
                    </p>
                </div>

                <div className="bg-white rounded-3xl border border-slate-200 shadow-[0_12px_32px_rgba(11,42,74,0.10)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 anim-scale-in">
                    <div className="lg:col-span-4 p-5 sm:p-6 border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col justify-between gap-5">
                        <div className="space-y-4 lg:my-auto">
                            <h3 className="font-serif-title text-xl font-bold text-[#0B2A4A]">Temukan lokasi usaha</h3>
                            <ul className="space-y-2.5 text-sm leading-relaxed text-slate-600">
                                <li className="rounded-xl border border-[#DCE8F5] bg-[#F2F7FC] p-3.5">
                                    <strong className="block text-[#0B2A4A]">Pilih penanda pada peta</strong>
                                    Lihat nama, kategori, dan alamat usaha yang ditampilkan.
                                </li>
                                <li className="rounded-xl border border-slate-200 p-3.5">
                                    <strong className="block text-[#0B2A4A]">Cari di peta lengkap</strong>
                                    Gunakan nama usaha atau alamat untuk menemukan lokasi yang dicari.
                                </li>
                            </ul>
                        </div>

                        <div className="pt-4 border-t border-slate-100">
                            <a href={urls.map} className="w-full min-h-11 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] active:bg-[#12386A] text-white text-sm font-semibold shadow-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#1E5AA8]">
                                <span>Buka Peta UMKM</span>
                                <svg aria-hidden="true" className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-8 relative min-h-[460px] bg-slate-100">
                        <div ref={mapRef} id="gis-main-map" className="w-full h-full min-h-[460px]"></div>

                        <div className="pointer-events-none absolute top-4 right-4 z-[400] hidden sm:flex items-center gap-3 bg-white/95 backdrop-blur-md p-3 rounded-2xl border border-slate-200 shadow-md">
                            <img src={images["hero-artisan.jpg"]} alt="" className="w-10 h-10 rounded-lg object-cover" />
                            <div>
                                <p className="text-xs font-bold text-[#0B2A4A]">Kelurahan Dermo</p>
                                <p className="text-[11px] text-slate-600">Kecamatan Mojoroto, Kota Kediri</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
