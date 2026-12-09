export default function Hero({ images }) {
    return (
        <section className="relative overflow-hidden pt-8 pb-14 lg:pt-14 lg:pb-20 bg-gradient-to-b from-[#F2F7FC] via-[#F6FAFD] to-[#EDF4FA]" id="hero-section">

            <div className="absolute inset-0 pointer-events-none -z-10 overflow-hidden flex items-center justify-center">
                <svg className="w-full h-full max-w-7xl" viewBox="0 0 1200 650" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="220" y1="20" x2="880" y2="520" stroke="#D3E3F2" strokeWidth="1.5" strokeDasharray="6 6" />
                    <ellipse cx="860" cy="280" rx="310" ry="190" stroke="#DBEAFE" strokeWidth="1.5" transform="rotate(-15 860 280)" />
                    <ellipse cx="835" cy="285" rx="260" ry="260" stroke="#E2EEFC" strokeWidth="1.5" />
                    <ellipse cx="820" cy="295" rx="200" ry="140" stroke="#CDE1F5" strokeWidth="1.2" strokeDasharray="4 4" transform="rotate(35 820 295)" />
                    <ellipse cx="540" cy="340" rx="170" ry="170" stroke="#E5F0FA" strokeWidth="1" />
                    <circle cx="850" cy="280" r="170" fill="#E2EDF9" filter="blur(75px)" opacity="0.75" />
                    <circle cx="200" cy="190" r="140" fill="#EAF3FB" filter="blur(60px)" opacity="0.6" />
                </svg>
            </div>

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                    <div className="lg:col-span-7 space-y-6 text-left anim-fade-left" id="hero-left-col">

                        <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#DCE8F5] shadow-[0_2px_8px_-2px_rgba(11,42,74,0.06)] text-[#1E5AA8] text-[11px] font-bold tracking-wider uppercase hero-pill section-badge">
                            <span className="w-2 h-2 rounded-full bg-[#1E5AA8] inline-block"></span>
                            <span>PORTAL RESMI UMKM DESA DERMO</span>
                        </div>

                        <h1 className="font-serif-title text-4xl sm:text-5xl lg:text-[54px] font-bold text-[#0B2A4A] tracking-tight leading-[1.14]">
                            Warisan Luhur, <span className="text-[#4FA3E0] font-serif-title font-medium">Sentuhan</span><br className="hidden sm:inline" />
                            <span className="text-[#4FA3E0] font-serif-title font-medium">Masa Depan:</span> Batik Desa<br className="hidden sm:inline" />
                            Dermo
                        </h1>

                        <p className="italic text-[#4A5E78] text-sm sm:text-base leading-relaxed max-w-xl font-normal pt-1">
                            Menghubungkan 50+ pengrajin batik tulis dan cap tradisional ke pasar global melalui inovasi digital berkelanjutan, presisi kriya tangan, dan nilai filosofis leluhur.
                        </p>

                        <div className="flex flex-wrap items-center gap-4 pt-2">
                            <a href="#peta-interaktif"
                                className="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] active:bg-[#12386a] text-white font-semibold text-sm shadow-[0_10px_25px_-5px_rgba(30,90,168,0.35)] transition-all duration-200 hover:-translate-y-0.5">
                                <svg className="w-4 h-4 text-white" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Lihat Peta UMKM</span>
                            </a>

                            <a href="#katalog-karya"
                                className="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-[#0B2A4A] font-semibold text-sm shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition-all duration-200 hover:-translate-y-0.5">
                                <svg className="w-4 h-4 text-[#0B2A4A]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 4h7v7H4V4zm10 0h7v7h-7V4zM4 14h7v7H4v-7zm10 0h7v7h-7v-7z"/>
                                </svg>
                                <span>Katalog Batik Unggulan</span>
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-5 relative flex justify-center lg:justify-end mt-8 lg:mt-0 anim-fade-right anim-delay-200" id="hero-right-col">
                        <div className="relative w-full max-w-[380px] sm:max-w-[420px]">

                            <div className="absolute -top-5 -left-4 sm:-left-7 z-20 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-[0_12px_28px_rgba(11,42,74,0.12)] border border-slate-100 flex items-center gap-3 float-badge">
                                <div className="w-10 h-10 rounded-xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center flex-shrink-0">
                                    <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <span className="text-sm font-extrabold text-[#0B2A4A] block leading-tight">58+ Gerai</span>
                                    <span className="text-[11px] text-slate-500 font-medium block leading-tight mt-0.5">100% Pewarna Alami</span>
                                </div>
                            </div>

                            <div className="relative rounded-[2rem] overflow-hidden shadow-[0_20px_50px_rgba(11,42,74,0.16)] bg-slate-900 group aspect-[358/363]">
                                <img src={images["hero-artisan.jpg"]}
                                    alt="Ibu Warsiti Pengrajin Batik Canting Tulis Klasik Desa Dermo"
                                    className="w-full h-full object-cover object-center group-hover:scale-102 transition-transform duration-700 ease-out" />
                            </div>

                            <div className="absolute -bottom-5 -right-3 sm:-right-7 z-20 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-[0_15px_35px_rgba(11,42,74,0.14)] border border-slate-100 flex items-center gap-3 float-badge-alt">
                                <div className="w-10 h-10 rounded-xl bg-[#1E5AA8] text-white flex items-center justify-center font-bold flex-shrink-0 shadow-md shadow-blue-800/25">
                                    <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div className="flex items-baseline gap-1">
                                        <span className="text-base font-extrabold text-[#0B2A4A] leading-none">4.98</span>
                                        <span className="text-xs text-slate-400 font-medium leading-none">/ 5.0</span>
                                    </div>
                                    <span className="text-[10px] text-slate-500 font-medium block mt-1 leading-none">1.2k+ Ulasan Terverifikasi</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    );
}
