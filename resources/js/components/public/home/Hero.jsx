export default function Hero({ images }) {
    const illustrationUrl = new URL('hero-batik-dermo.webp', images['hero-artisan.jpg']).href;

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
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-9 lg:gap-8 items-center">

                    <div className="lg:col-span-7 space-y-5 text-left anim-fade-in" id="hero-left-col">

                        <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#DCE8F5] shadow-[0_2px_8px_-2px_rgba(11,42,74,0.06)] text-[#1E5AA8] text-[11px] font-bold tracking-wider uppercase">
                            <span className="w-2 h-2 rounded-full bg-[#1E5AA8] inline-block"></span>
                            <span>KELURAHAN DERMO · KOTA KEDIRI</span>
                        </div>

                        <h1 className="font-serif-title max-w-[18ch] text-4xl sm:text-5xl xl:text-[54px] font-bold text-[#0B2A4A] tracking-tight leading-[1.14]">
                            Jelajahi Potensi Lokal, <span className="text-[#1E5AA8]">Kenali UMKM Dermo.</span>
                        </h1>

                        <p className="text-[#4A5E78] text-base leading-relaxed max-w-xl">
                            Temukan beragam usaha lokal, kenali karya batik, dan jelajahi persebaran UMKM Kelurahan Dermo melalui peta interaktif.
                        </p>

                        <div className="flex flex-wrap items-center gap-3 pt-1">
                            <a href="#peta-interaktif"
                                className="inline-flex min-h-11 items-center gap-2.5 px-5 sm:px-6 py-3 rounded-full bg-[#1E5AA8] hover:bg-[#164785] active:bg-[#12386a] text-white font-semibold text-sm shadow-sm motion-safe:transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#1E5AA8]">
                                <svg aria-hidden="true" className="w-4 h-4 text-white" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Jelajahi Peta UMKM</span>
                            </a>

                            <a href="#katalog-karya"
                                className="inline-flex min-h-11 items-center gap-2.5 px-5 sm:px-6 py-3 rounded-full bg-white hover:bg-slate-50 border border-[#D6E5F2] text-[#0B2A4A] font-semibold text-sm shadow-xs active:bg-[#EAF3FB] motion-safe:transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#1E5AA8]">
                                <svg aria-hidden="true" className="w-4 h-4 text-[#0B2A4A]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 4h7v7H4V4zm10 0h7v7h-7V4zM4 14h7v7H4v-7zm10 0h7v7h-7v-7z"/>
                                </svg>
                                <span>Lihat Karya Batik</span>
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-5 relative flex justify-center lg:justify-end anim-fade-in" id="hero-right-col">
                        <figure className="relative w-full max-w-[380px] sm:max-w-[420px] pt-5 pb-7">
                            <div className="absolute top-0 left-2 z-20 inline-flex items-center gap-2 rounded-full border border-[#DCE8F5] bg-white px-3 py-2 text-xs font-semibold text-[#1E5AA8] shadow-sm">
                                <svg aria-hidden="true" className="size-4 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M17.657 16.657 12 22l-5.657-5.343a8 8 0 1 1 11.314 0Z"/>
                                    <circle cx="12" cy="11" r="2.5" />
                                </svg>
                                Kecamatan Mojoroto
                            </div>

                            <div className="relative rounded-[2rem] overflow-hidden shadow-[0_12px_32px_rgba(11,42,74,0.12)] bg-slate-900 aspect-[358/363]">
                                <img src={illustrationUrl}
                                    alt="Ilustrasi pengrajin batik sedang membatik dengan canting." width="1520" height="855" fetchPriority="high"
                                    className="w-full h-full object-cover object-[92%_50%]" />
                            </div>

                            <figcaption className="absolute bottom-0 left-2 px-1.5 py-2 text-xs font-medium text-slate-600">
                                Ilustrasi AI
                            </figcaption>

                            <div className="absolute bottom-0 right-2 z-20 rounded-full border border-[#DCE8F5] bg-white px-3 py-2 text-xs font-semibold text-[#0B2A4A] shadow-sm">
                                Kelurahan Dermo
                            </div>
                        </figure>
                    </div>

                </div>
            </div>
        </section>
    );
}
