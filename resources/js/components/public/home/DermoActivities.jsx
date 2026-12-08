export default function DermoActivities({ images }) {
    return (
        <section id="potensi-aktivitas-dermo" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">

            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 anim-fade-up">
                <div>
                    <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                        <span>POTENSI &amp; KEGIATAN</span>
                    </div>
                    <h2 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">
                        Potensi dan Aktivitas Kelurahan Dermo
                    </h2>
                    <p className="text-sm text-slate-500 mt-1 max-w-xl">
                        Jelajahi potensi usaha lokal, kreativitas masyarakat, serta berbagai kegiatan yang mencerminkan semangat kebersamaan Kelurahan Dermo.
                    </p>
                </div>
                <a href="https://kel-dermo.kedirikota.go.id/" className="inline-flex items-center gap-2 text-sm font-semibold text-[#1E5AA8] hover:text-[#164785]">
                    <span>Jelajahi Kelurahan Dermo</span>
                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-12 gap-5 stagger-children" id="bento-grid">

                <a href="https://kel-dermo.kedirikota.go.id/batik-dermo" aria-labelledby="potensi-batik-dermo" className="md:col-span-7 h-80 sm:h-96 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
                    <img src={images["dermo-batik.jpg"]} alt="Dokumentasi Batik Dermo dari Kelurahan Dermo" width="1024" height="1010" loading="lazy" decoding="async" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent p-6 sm:p-8 flex flex-col justify-end text-white">
                        <span className="text-[10px] uppercase font-bold tracking-widest text-[#4FA3E0]">KERAJINAN LOKAL</span>
                        <h3 id="potensi-batik-dermo" className="font-serif-title text-xl sm:text-2xl font-bold mt-1">Batik Dermo</h3>
                        <p className="text-xs text-slate-300 mt-1 line-clamp-2">Motif batik khas Dermo terinspirasi dari kehidupan sehari-hari dan gotong royong warga.</p>
                    </div>
                </a>

                <a href="https://kel-dermo.kedirikota.go.id/zerowaste" aria-labelledby="potensi-zero-waste" className="md:col-span-5 h-80 sm:h-96 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
                    <img src={images["dermo-zero-waste.jpg"]} alt="Dokumentasi program ZeroWaste Dermo" width="1200" height="800" loading="lazy" decoding="async" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent p-6 sm:p-8 flex flex-col justify-end text-white">
                        <span className="text-[10px] uppercase font-bold tracking-widest text-emerald-400">PEDULI LINGKUNGAN</span>
                        <h3 id="potensi-zero-waste" className="font-serif-title text-xl font-bold mt-1">Inovasi ZeroWaste</h3>
                        <p className="text-xs text-slate-300 mt-1 line-clamp-2">Warga mengurangi sampah lewat bank sampah, pengomposan, dan edukasi lingkungan.</p>
                    </div>
                </a>

                <a href="https://kel-dermo.kedirikota.go.id/semangat-kolaborasi-kelurahan-dermo-sambut-mahasiswa-kkn-t-unp-kediri-2026" aria-labelledby="kegiatan-kkn-dermo" className="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
                    <img src={images["dermo-kkn-unp.jpg"]} alt="Penyambutan mahasiswa KKN-T UNP Kediri di Kelurahan Dermo" width="960" height="720" loading="lazy" decoding="async" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                        <span className="text-[10px] uppercase font-bold tracking-widest text-sky-300">PEMBERDAYAAN MASYARAKAT</span>
                        <h3 id="kegiatan-kkn-dermo" className="font-serif-title text-lg font-bold mt-1">Kolaborasi Mahasiswa KKN-T UNP Kediri</h3>
                        <p className="text-xs text-slate-300 mt-1 line-clamp-2">Kelurahan menyambut mahasiswa untuk program ekonomi kreatif, lingkungan, dan edukasi warga.</p>
                    </div>
                </a>

                <a href="https://kel-dermo.kedirikota.go.id/semarak-hut-ri-ke-81-lurah-dermo-resmi-buka-turnamen-bola-voli-antar-rt" aria-labelledby="kegiatan-voli-dermo" className="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
                    <img src={images["dermo-voli-antar-rt.jpg"]} alt="Dokumentasi pembukaan turnamen bola voli antar-RT di Dermo" width="960" height="640" loading="lazy" decoding="async" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                        <span className="text-[10px] uppercase font-bold tracking-widest text-amber-300">SOLIDARITAS WARGA</span>
                        <h3 id="kegiatan-voli-dermo" className="font-serif-title text-lg font-bold mt-1">Turnamen Bola Voli Antar-RT</h3>
                        <p className="text-xs text-slate-300 mt-1 line-clamp-2">Warga Dermo menyambut HUT ke-81 RI lewat turnamen voli antar-RT.</p>
                    </div>
                </a>

                <a href="https://kel-dermo.kedirikota.go.id/memperkuat-sinergi-kelurahan-dermo-sukses-gelar-musrenbang-dan-musbangkel-2027" aria-labelledby="kegiatan-musrenbang-dermo" className="md:col-span-4 h-72 rounded-3xl overflow-hidden relative group shadow-md bg-slate-900 bento-item anim-fade-up">
                    <img src={images["dermo-musrenbang-musbangkel.jpg"]} alt="Dokumentasi forum Musrenbang dan Musbangkel Dermo" width="960" height="720" loading="lazy" decoding="async" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-6 flex flex-col justify-end text-white">
                        <span className="text-[10px] uppercase font-bold tracking-widest text-rose-300">PEMBANGUNAN KELURAHAN</span>
                        <h3 id="kegiatan-musrenbang-dermo" className="font-serif-title text-lg font-bold mt-1">Musrenbang dan Musbangkel</h3>
                        <p className="text-xs text-slate-300 mt-1 line-clamp-2">Forum warga untuk mengusulkan prioritas pembangunan Dermo tahun anggaran 2027.</p>
                    </div>
                </a>

            </div>
        </section>
    );
}
