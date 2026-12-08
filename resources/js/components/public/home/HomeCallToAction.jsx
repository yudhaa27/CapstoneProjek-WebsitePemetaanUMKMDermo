export default function HomeCallToAction({ urls }) {
    return (
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div className="bg-gradient-to-r from-[#0B2A4A] via-[#123E75] to-[#1E5AA8] rounded-[2.5rem] p-8 sm:p-14 text-white shadow-2xl relative overflow-hidden anim-scale-in">

                <div className="absolute inset-0 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-5 pointer-events-none"></div>

                <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

                    <div className="lg:col-span-7 space-y-5">
                        <span className="text-xs font-bold tracking-wider uppercase text-[#4FA3E0] bg-white/10 px-3.5 py-1.5 rounded-full border border-white/20 inline-block">
                            PEMBERDAYAAN UMKM & EKONOMI DESA
                        </span>
                        <h2 className="font-serif-title text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                            Miliki Usaha di Desa Dermo? Digitalisasi Toko Anda Sekarang
                        </h2>
                        <p className="text-sm sm:text-base text-slate-200 leading-relaxed font-normal max-w-xl">
                            Daftarkan produk dan usaha Anda ke dalam platform resmi pemetaan UMKM Desa Dermo untuk memperluas jangkauan pasar, promosi terintegrasi, dan pembinaan berkala.
                        </p>
                        <div className="pt-2 flex flex-wrap items-center gap-4">
                            <a href={urls.login} className="px-7 py-3.5 rounded-full bg-white text-[#0B2A4A] font-bold text-sm shadow-lg hover:bg-slate-100 transition-all hover:-translate-y-0.5">
                                Daftarkan Usaha Anda &rarr;
                            </a>
                            <a href={urls.map} className="px-7 py-3.5 rounded-full bg-transparent border border-white/40 hover:bg-white/10 text-white font-semibold text-sm transition">
                                Buka Peta Wilayah
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-5 space-y-3">
                        <div className="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                            <div className="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold flex-shrink-0">
                                ✓
                            </div>
                            <div>
                                <span className="text-sm font-bold block">Terdata di Peta GIS Resmi</span>
                                <span className="text-xs text-slate-300">Titik koordinat presisi dapat diakses publik.</span>
                            </div>
                        </div>

                        <div className="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                            <div className="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center font-bold flex-shrink-0">
                                ✓
                            </div>
                            <div>
                                <span className="text-sm font-bold block">Profil Usaha & Katalog Online</span>
                                <span className="text-xs text-slate-300">Foto karya dan kontak WhatsApp terhubung langsung.</span>
                            </div>
                        </div>

                        <div className="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-3 cta-feature-card">
                            <div className="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-300 flex items-center justify-center font-bold flex-shrink-0">
                                ✓
                            </div>
                            <div>
                                <span className="text-sm font-bold block">Akses Pembinaan & Pasar Digital</span>
                                <span className="text-xs text-slate-300">Mendukung klasterisasi potensi ekonomi desa.</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    );
}
