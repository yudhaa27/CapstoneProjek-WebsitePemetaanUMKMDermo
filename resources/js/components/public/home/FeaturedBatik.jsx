import PublicLink from '../PublicLink';
export default function FeaturedBatik({ images, urls }) {
    return (
        <section id="katalog-karya" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">

            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 anim-fade-up">
                <div>
                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                        <span>Katalog Karya Unggulan</span>
                    </div>
                    <h2 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">Katalog Karya Batik Unggulan</h2>
                    <p className="text-sm text-slate-500 mt-1.5 max-w-2xl">
                        Koleksi mahakarya batik tulis dan cap asli Desa Dermo dengan standar mutu tinggi, pewarnaan alami, dan nilai filosofis adiluhung.
                    </p>
                </div>
                <div className="flex items-center gap-2">
                    <button className="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 shadow-xs" aria-label="Previous">
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button className="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-600 shadow-xs" aria-label="Next">
                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children" id="catalog-grid">

                <div className="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col md:flex-row group hover:shadow-xl transition-all duration-300 anim-fade-up">
                    <div className="md:w-1/2 relative overflow-hidden bg-slate-900">
                        <img src={images["batik-product-1.jpg"]} alt="Sentra Batik Tulis Pagi Sore" className="w-full h-64 md:h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                        <span className="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                            BATIK TULIS KLASIK
                        </span>
                    </div>
                    <div className="md:w-1/2 p-7 sm:p-8 flex flex-col justify-between">
                        <div className="space-y-3">
                            <span className="text-xs font-bold uppercase tracking-wider text-[#1E5AA8]">MAHAKARYA UNGGULAN</span>
                            <h3 className="font-serif-title text-2xl font-bold text-[#0B2A4A] leading-tight">
                                Sentra Batik Tulis "Pagi Sore"
                            </h3>
                            <p className="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                Motif Parang Seling Kembang Dermo dengan proses pewarna alami ekstrak daun indigofera dan kulit kayu tingi. Membutuhkan waktu pembuatan 45 hari kerja tangan.
                            </p>
                            <div className="pt-2">
                                <span className="text-xs text-slate-400 block font-medium">Rentang Harga</span>
                                <span className="text-lg sm:text-xl font-bold text-[#0B2A4A]">Rp 850.000 - Rp 1.500.000</span>
                            </div>
                        </div>
                        <div className="flex items-center gap-3 pt-6">
                            <PublicLink group="catalog" href={urls.catalog} className="px-5 py-2.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] text-white text-xs font-semibold shadow-md shadow-[#1E5AA8]/20 transition">
                                Pesan Sekarang
                            </PublicLink>
                            <PublicLink group="catalog" href={urls.catalog} className="px-5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                Rincian Produk
                            </PublicLink>
                        </div>
                    </div>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
                    <div className="relative h-56 overflow-hidden bg-slate-100">
                        <img src={images["batik-product-2.jpg"]} alt="Batik Canting Mas Dermo" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                        <span className="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                            BATIK TULIS SOGAN
                        </span>
                    </div>
                    <div className="p-6 space-y-3">
                        <span className="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">BATIK WARISAN</span>
                        <h3 className="font-serif-title text-xl font-bold text-[#0B2A4A]">Batik Canting Mas</h3>
                        <p className="text-xs text-slate-500 line-clamp-2">Kain motif Sekar Jagad Dermo dengan sentuhan sogan cokelat khas keraton Mataraman.</p>
                        <div className="pt-2 flex items-center justify-between border-t border-slate-100">
                            <span className="text-sm font-bold text-[#0B2A4A]">Rp 650.000 - Rp 950.000</span>
                            <PublicLink group="catalog" href={urls.catalog} className="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </PublicLink>
                        </div>
                    </div>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
                    <div className="relative h-56 overflow-hidden bg-slate-100">
                        <img src={images["batik-product-3.jpg"]} alt="Girilukisan Lawas" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                        <span className="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                            BATIK TULIS LAWASAN
                        </span>
                    </div>
                    <div className="p-6 space-y-3">
                        <span className="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">CORAK TRADISIONAL</span>
                        <h3 className="font-serif-title text-xl font-bold text-[#0B2A4A]">Girilukisan Lawas</h3>
                        <p className="text-xs text-slate-500 line-clamp-2">Tekstur kain mori primissima dengan cantingan rapat motif sidomukti bermakna kemakmuran.</p>
                        <div className="pt-2 flex items-center justify-between border-t border-slate-100">
                            <span className="text-sm font-bold text-[#0B2A4A]">Rp 450.000 - Rp 750.000</span>
                            <PublicLink group="catalog" href={urls.catalog} className="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </PublicLink>
                        </div>
                    </div>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
                    <div className="relative h-56 overflow-hidden bg-slate-100">
                        <img src={images["village-drying.jpg"]} alt="Batik Indigofera Alam" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                        <span className="absolute top-4 left-4 bg-emerald-800/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                            PEWARNA ALAMI
                        </span>
                    </div>
                    <div className="p-6 space-y-3">
                        <span className="text-[10px] uppercase font-bold text-emerald-600 tracking-wider">RAMAH LINGKUNGAN</span>
                        <h3 className="font-serif-title text-xl font-bold text-[#0B2A4A]">Batik Indigofera Alam</h3>
                        <p className="text-xs text-slate-500 line-clamp-2">Warna biru lembut alami hasil fermentasi tanaman lokal tanpa bahan kimia sintetis.</p>
                        <div className="pt-2 flex items-center justify-between border-t border-slate-100">
                            <span className="text-sm font-bold text-[#0B2A4A]">Rp 550.000 - Rp 900.000</span>
                            <PublicLink group="catalog" href={urls.catalog} className="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </PublicLink>
                        </div>
                    </div>
                </div>

                <div className="bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden flex flex-col justify-between group hover:shadow-xl transition-all duration-300">
                    <div className="relative h-56 overflow-hidden bg-slate-100">
                        <img src={images["batik-product-4.jpg"]} alt="Gerai Kriya Berkah" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                        <span className="absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full">
                            KRIYA & AKSESORIS
                        </span>
                    </div>
                    <div className="p-6 space-y-3">
                        <span className="text-[10px] uppercase font-bold text-[#1E5AA8] tracking-wider">PRODUK TURUNAN</span>
                        <h3 className="font-serif-title text-xl font-bold text-[#0B2A4A]">Gerai Kriya Berkah</h3>
                        <p className="text-xs text-slate-500 line-clamp-2">Aneka tas jinjing, dompet, selendang, dan aksesori kombinasi kain batik tulis dan anyaman.</p>
                        <div className="pt-2 flex items-center justify-between border-t border-slate-100">
                            <span className="text-sm font-bold text-[#0B2A4A]">Rp 85.000 - Rp 350.000</span>
                            <PublicLink group="catalog" href={urls.catalog} className="w-8 h-8 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </PublicLink>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    );
}
