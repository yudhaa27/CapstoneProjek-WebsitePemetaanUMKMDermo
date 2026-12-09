export default function HomeStatistics({ totalUmkm, clusterCount, clusterCost }) {
    return (
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-2 mb-20 relative z-20">
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 stagger-children" id="stats-grid">

                <div className="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
                    <div className="flex items-center justify-between mb-6">
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                            <svg className="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            100% Terverifikasi
                        </span>
                    </div>
                    <div>
                        <p className="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                            {totalUmkm}<span className="text-2xl text-[#1E5AA8] font-sans">+</span>
                        </p>
                        <h3 className="text-sm font-bold text-[#0B2A4A] mt-3.5">Basis Data UMKM</h3>
                        <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                            Unit usaha Kelurahan Dermo dengan atribut data terisi lengkap.
                        </p>
                    </div>
                </div>

                <div className="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
                    <div className="flex items-center justify-between mb-6">
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </div>
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                            <svg className="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            K-Modes
                        </span>
                    </div>
                    <div>
                        <p className="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                            {clusterCount}{' '}<span className="text-2xl font-serif text-[#1E5AA8]">Klaster</span>
                        </p>
                        <h3 className="text-sm font-bold text-[#0B2A4A] mt-3.5">Segmentasi Klaster</h3>
                        <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                            Pengelompokan profil usaha berdasarkan kesamaan pola atribut.
                        </p>
                    </div>
                </div>

                <div className="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
                    <div className="flex items-center justify-between mb-6">
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </div>
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                            <svg className="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Kategorikal
                        </span>
                    </div>
                    <div>
                        <p className="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                            05 <span className="text-2xl font-serif text-[#1E5AA8]">Atribut</span>
                        </p>
                        <h3 className="text-sm font-bold text-[#0B2A4A] mt-3.5">Dimensi Analisis</h3>
                        <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                            Produk, jangkauan pasar, layanan, legalitas, & kepemilikan.
                        </p>
                    </div>
                </div>

                <div className="bg-white p-6 sm:p-7 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.04)] hover:shadow-[0_16px_36px_rgba(11,42,74,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group anim-fade-up">
                    <div className="flex items-center justify-between mb-6">
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center transition-colors group-hover:bg-[#1E5AA8] group-hover:text-white">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-semibold">
                            <svg className="w-3.5 h-3.5 text-[#1E5AA8]" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Matching Mode
                        </span>
                    </div>
                    <div>
                        <p className="font-serif-title text-4xl sm:text-[42px] font-bold text-[#0B2A4A] tracking-tight leading-none">
                            {clusterCost ?? <>100<span className="text-2xl text-[#1E5AA8] font-sans">%</span></>}
                        </p>
                        <h3 className="text-sm font-bold text-[#0B2A4A] mt-3.5">
                            {clusterCost !== null ? 'Cost Dissimilarity' : 'Presisi Data Terpetakan'}
                        </h3>
                        <p className="text-xs text-slate-500 mt-1 leading-relaxed">
                            {clusterCost !== null ? 'Jarak ketidaksamaan modus minimum hasil konvergensi.' : 'Seluruh koordinat dan profil usaha sukses terpetakan di GIS.'}
                        </p>
                    </div>
                </div>

            </div>
        </section>
    );
}
