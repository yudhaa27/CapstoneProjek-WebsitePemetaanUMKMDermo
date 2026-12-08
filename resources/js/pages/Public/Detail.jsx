import PublicLink from '../../components/public/PublicLink';
import { useRef } from 'react';
import BusinessGallery from '../../components/public/BusinessGallery';
import { usePublicLeaflet } from '../../hooks/usePublicLeaflet';
import PublicLayout from '../../layouts/PublicLayout';

export default function Detail({ layout, business, location, gallery, related }) {
    const { urls } = layout;
    const mapRef = useRef(null);
    usePublicLeaflet(mapRef, { location });

    return (
        <PublicLayout layout={layout}>
            <div className="bg-white border-b border-[#DCE7F2]/80">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
                    <nav className="flex items-center gap-2 text-xs text-slate-500">
                        <PublicLink group="home" href={urls.home} className="hover:text-[#1E5AA8] font-medium transition">Beranda</PublicLink>
                        <span className="text-slate-300">/</span>
                        <PublicLink group="catalog" href={urls.catalog} className="hover:text-[#1E5AA8] font-medium transition">Katalog UMKM</PublicLink>
                        <span className="text-slate-300">/</span>
                        <span className="text-[#0B2A4A] font-bold truncate">{business.name}</span>
                    </nav>
                </div>
            </div>

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

                <div className="bg-white rounded-[32px] border border-[#DCE7F2] shadow-[0_12px_40px_rgba(11,42,74,0.06)] overflow-hidden">
                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-0">

                        <BusinessGallery key={business.id} gallery={gallery} category={business.category} />

                        <div className="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between space-y-6">
                            <div className="space-y-5">

                                <div className="flex flex-wrap items-center gap-2">
                                    {business.cluster && (

                                        <span className={"px-3.5 py-1 rounded-full text-xs font-extrabold " + business.cluster.color + " text-white shadow-sm flex items-center gap-2"}>
                                            <span className="w-2 h-2 rounded-full bg-white/80 animate-ping"></span>
                                            {business.cluster.label}
                                        </span>
                                    )}

                                    {business.productType && (
                                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                            🏷️ {business.productType}
                                        </span>
                                    )}

                                    <span className="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 capitalize">
                                        Skala: {business.scale}
                                    </span>
                                </div>

                                <div>
                                    <h1 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A] tracking-tight leading-tight">
                                        {business.name}
                                    </h1>
                                    <span className="text-xs font-medium text-slate-400 mt-1 block">
                                        Unit Usaha Terdaftar Kelurahan Dermo, Kec. Mojoroto, Kota Kediri
                                    </span>
                                </div>

                                <div className="text-sm text-slate-600 leading-relaxed space-y-1.5 pt-2">
                                    <span className="text-xs font-bold uppercase tracking-wider text-[#1E5AA8] block">Profil & Deskripsi Usaha</span>
                                    <p className="leading-relaxed">
                                        {business.description ?? 'Unit usaha warga Kelurahan Dermo yang berkomitmen memberikan kualitas terbaik dengan memadukan keahlian kriya tangan, standar mutu prima, dan kearifan lokal Nusantara.'}
                                    </p>
                                </div>

                                <div className="pt-4 border-t border-[#E2EDF9]">
                                    <span className="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-3">
                                        Karakteristik & Variabel Analisis K-Modes
                                    </span>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">

                                        <div className="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                            <span className="text-slate-400 font-bold block uppercase text-[10px]">1. Jangkauan Pasar</span>
                                            <span className="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                                🌐 {business.marketReach ?? 'Lokal'}
                                            </span>
                                        </div>

                                        <div className="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                            <span className="text-slate-400 font-bold block uppercase text-[10px]">2. Jenis Pelayanan</span>
                                            <span className="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                                🛒 {business.serviceType ?? 'Offline'}
                                            </span>
                                        </div>

                                        <div className="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                            <span className="text-slate-400 font-bold block uppercase text-[10px]">3. Status Legalitas</span>
                                            <span className={"font-bold mt-1 inline-flex items-center gap-1.5 text-sm " + (business.isLegal ? 'text-emerald-700' : 'text-slate-700')}>
                                                <span className={"w-2 h-2 rounded-full " + (business.isLegal ? 'bg-emerald-500' : 'bg-slate-400')}></span>
                                                {business.legality ?? 'Belum terverifikasi'}
                                            </span>
                                        </div>

                                        <div className="p-3.5 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9]">
                                            <span className="text-slate-400 font-bold block uppercase text-[10px]">4. Status Kepemilikan</span>
                                            <span className="text-[#0B2A4A] font-extrabold mt-1 block text-sm">
                                                🏠 {business.ownership ?? 'Milik Sendiri'}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="mt-3 p-4 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9] space-y-2 text-xs">
                                        <div className="flex items-start gap-2.5 text-slate-600">
                                            <svg className="w-4 h-4 text-[#1E5AA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <div>
                                                <span className="text-slate-400 font-bold uppercase text-[10px] block">Alamat Fisik:</span>
                                                <span className="font-medium text-[#0B2A4A]">{business.address}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="pt-6 border-t border-[#E2EDF9] flex flex-wrap items-center gap-3">
                                {business.whatsappUrl && (
                                    <a href={business.whatsappUrl} target="_blank"
                                        className="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5">
                                        <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        <span>Hubungi via WhatsApp</span>
                                    </a>
                                )}

                                <a href="#lokasi-peta" className="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-[#EAF3FB] hover:bg-[#1E5AA8] text-[#1E5AA8] hover:text-white font-bold text-xs sm:text-sm transition-all shadow-xs">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Lihat Lokasi di Peta</span>
                                </a>

                                <PublicLink group="catalog" href={urls.catalog} className="inline-flex items-center gap-1.5 px-4 py-3.5 rounded-2xl border border-[#DCE7F2] text-slate-600 hover:text-[#0B2A4A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition">
                                    <span>&larr; Kembali ke Katalog</span>
                                </PublicLink>
                            </div>
                        </div>
                    </div>
                </div>

                {location && (
                    <div id="lokasi-peta" className="bg-white p-7 sm:p-10 rounded-[32px] border border-[#DCE7F2] shadow-[0_10px_30px_rgba(11,42,74,0.05)] space-y-5">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div>
                                <span className="text-[11px] font-bold uppercase tracking-wider text-[#1E5AA8] block">Sistem Informasi Geografis</span>
                                <h2 className="font-serif-title text-2xl font-bold text-[#0B2A4A] mt-0.5">Lokasi Geospasial Pada Peta</h2>
                                <p className="text-xs text-slate-500 mt-1">Koordinat: <span className="font-mono text-slate-700">{location.lat}, {location.lng}</span> (Kelurahan Dermo, Kec. Mojoroto, Kota Kediri)</p>
                            </div>
                            <div className="flex items-center gap-2">
                                <a href={`https://www.google.com/maps/search/?api=1&query=${location.lat},${location.lng}`} target="_blank"
                                    className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                    <span>Buka di Google Maps</span>
                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href={urls.map} className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-bold transition shadow-sm">
                                    <span>Peta Lengkap SIG &rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div ref={mapRef} id="umkm-location-map" className="w-full h-96 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
                    </div>
                )}

                {related.length > 0 && (
                    <div className="space-y-6 pt-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <span className="text-[11px] font-bold uppercase tracking-wider text-[#1E5AA8] block">Rekomendasi Lainnya</span>
                                <h2 className="font-serif-title text-2xl font-bold text-[#0B2A4A] mt-0.5">Usaha Serupa di Kelurahan Dermo</h2>
                            </div>
                            <PublicLink group="catalog" href={business.categoryUrl} className="text-xs font-bold text-[#1E5AA8] hover:underline flex items-center gap-1">
                                <span>Lihat Semua {business.category}</span>
                                <span>&rarr;</span>
                            </PublicLink>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            {related.map(rel => (
                                <div key={rel.id} className="bg-white rounded-3xl border border-[#DCE7F2] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all overflow-hidden flex flex-col justify-between group">
                                    <div>
                                        <div className="aspect-[16/10] bg-slate-900 overflow-hidden relative">
                                            {rel.photoUrl ? (
                                                <img src={rel.photoUrl} alt={rel.name} className="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                                            ) : (
                                                <div className="w-full h-full bg-gradient-to-tr from-[#0B2A4A] to-[#1E5AA8] flex items-center justify-center text-white font-serif text-2xl font-bold">
                                                    {rel.photoFallback}
                                                </div>
                                            )}
                                            <span className="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-[#0B2A4A]">
                                                {rel.category}
                                            </span>
                                        </div>
                                        <div className="p-5">
                                            <h3 className="font-serif-title text-lg font-bold text-[#0B2A4A] group-hover:text-[#1E5AA8] transition line-clamp-1">
                                                {rel.name}
                                            </h3>
                                            <p className="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                                {rel.description ?? rel.address}
                                            </p>
                                        </div>
                                    </div>

                                    <div className="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span className="text-slate-400 font-medium capitalize">Skala: {rel.scale}</span>
                                        <PublicLink group="catalog" href={rel.detailUrl} className="font-bold text-[#1E5AA8] hover:underline flex items-center gap-1">
                                            <span>Lihat Profil</span>
                                            <span>&rarr;</span>
                                        </PublicLink>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </PublicLayout>
    );
}
