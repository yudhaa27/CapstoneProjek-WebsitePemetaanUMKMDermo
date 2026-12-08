import PublicLink from './PublicLink';
export default function CatalogCard({ business }) {
    return (
        <div className="bg-white rounded-[26px] border border-[#E2EDF9] shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_20px_40px_rgba(11,42,74,0.09)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group overflow-hidden">

            <div>

                <div className="relative aspect-[16/10] bg-slate-900 overflow-hidden">
                    {business.photoUrl ? (
                        <img src={business.photoUrl} alt={business.name}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    ) : (
                        <div className="w-full h-full bg-gradient-to-tr from-[#0B2A4A] via-[#1E5AA8] to-[#4FA3E0] flex flex-col items-center justify-center text-white p-6 text-center">
                            <span className="text-4xl font-serif font-black tracking-wider text-white/90">
                                {business.photoFallback}
                            </span>
                            <span className="text-xs font-semibold text-sky-200 mt-1 line-clamp-1">
                                {business.category ?? 'UMKM Desa Dermo'}
                            </span>
                        </div>
                    )}

                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-black/20 pointer-events-none"></div>

                    <div className="absolute top-3.5 left-3.5 flex flex-wrap gap-1.5 z-10">

                        <span className="px-3 py-1 rounded-full text-[11px] font-bold bg-white/95 backdrop-blur-md text-[#0B2A4A] shadow-sm">
                            {business.category ?? 'Umum'}
                        </span>
                    </div>

                    {business.cluster && (

                        <div className="absolute top-3.5 right-3.5 z-10">
                            <span className={"px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider " + business.cluster.color + " text-white shadow-sm backdrop-blur-md"}>
                                {business.cluster.label}
                            </span>
                        </div>
                    )}

                    {business.productType && (
                        <div className="absolute bottom-3 left-3.5 z-10">
                            <span className="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-950/75 backdrop-blur-md text-sky-200">
                                🏷️ {business.productType}
                            </span>
                        </div>
                    )}
                </div>

                <div className="p-6">

                    <h2 className="font-serif-title text-xl font-bold text-[#0B2A4A] group-hover:text-[#1E5AA8] transition-colors leading-snug line-clamp-1">
                        <PublicLink group="catalog" href={business.detailUrl}>
                            {business.name}
                        </PublicLink>
                    </h2>

                    <p className="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                        {business.description ?? 'Unit usaha binaan Kelurahan Dermo dengan produk dan pelayanan unggulan masyarakat lokal.'}
                    </p>

                    <div className="mt-4 p-3 rounded-2xl bg-[#F6F9FD] border border-[#E2EDF9] space-y-1.5 text-[11px]">
                        <div className="flex items-center justify-between text-slate-600">
                            <span className="text-slate-400 font-medium">Jangkauan Pasar:</span>
                            <span className="font-bold text-[#0B2A4A]">
                                {business.marketReach}
                            </span>
                        </div>
                        <div className="flex items-center justify-between text-slate-600">
                            <span className="text-slate-400 font-medium">Layanan:</span>
                            <span className="font-semibold text-slate-700">
                                {business.serviceType}
                            </span>
                        </div>
                        <div className="flex items-center justify-between text-slate-600">
                            <span className="text-slate-400 font-medium">Legalitas:</span>
                            <span className="font-semibold text-emerald-700">
                                {business.legality}
                            </span>
                        </div>
                    </div>

                    <div className="flex items-start gap-2 mt-4 text-xs text-slate-500">
                        <svg className="w-4 h-4 text-[#1E5AA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span className="line-clamp-1">{business.address}</span>
                    </div>
                </div>
            </div>

            <div className="px-6 py-4 bg-slate-50/70 border-t border-[#F0F4F9] flex items-center justify-between gap-2">

                {business.whatsappUrl ? (
                    <a href={business.whatsappUrl} target="_blank"
                        className="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition">
                        <svg className="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                ) : (
                    <span className="text-[11px] text-slate-400 font-medium">Pelayanan Toko</span>
                )}

                <PublicLink group="catalog" href={business.detailUrl}
                    className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#EAF3FB] hover:bg-[#1E5AA8] text-[#1E5AA8] hover:text-white text-xs font-bold transition-all shadow-xs">
                    <span>Rincian & Peta</span>
                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"/></svg>
                </PublicLink>
            </div>

        </div>
    );
}
