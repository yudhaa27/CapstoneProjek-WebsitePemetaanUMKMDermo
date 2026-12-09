const dissimilarityExplanation = 'Skor yang menunjukkan tingkat ketidaksamaan karakteristik UMKM dalam kelompoknya. Semakin kecil nilainya, semakin rendah ketidaksamaan dalam kelompok untuk konfigurasi clustering tersebut.';

const icons = {
    catalog: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m1 4h1m4-4h1m-1 4h1m-7 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    cluster: 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055ZM20.488 9H15V3.512A9.025 9.025 0 0120.488 9Z',
    attributes: 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
    score: 'M4 20V10h4v10m2 0V5h4v15m2 0v-7h4v7M3 20h18',
};

function StatisticCard({ icon, badge, value, label, children }) {
    return (
        <article className="bg-white p-6 sm:p-7 lg:p-5 xl:p-7 rounded-[24px] border border-[#DCE8F5] shadow-[0_6px_24px_rgba(11,42,74,0.05)] hover:shadow-[0_10px_26px_rgba(11,42,74,0.08)] motion-safe:transition-shadow flex flex-col gap-4 anim-fade-in">
            <div className="flex items-center justify-between flex-wrap gap-2">
                <span className="size-10 shrink-0 rounded-xl bg-[#EAF3FB] text-[#1E5AA8] grid place-items-center">
                    <svg aria-hidden="true" className="size-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" d={icons[icon]} />
                    </svg>
                </span>
                <span className="rounded-full bg-[#F2F7FC] text-[#1E5AA8] px-2.5 py-1 text-xs font-semibold">
                    {badge}
                </span>
            </div>

            <div>
                <p className={value === null
                    ? 'font-serif-title text-2xl font-bold leading-tight text-[#0B2A4A]'
                    : 'font-serif-title text-4xl xl:text-[42px] font-bold tracking-tight leading-none text-[#0B2A4A]'}>
                    {value ?? 'Belum tersedia'}
                </p>
                <h3 className="mt-2 text-sm font-bold text-[#0B2A4A]">{label}</h3>
                {children}
            </div>
        </article>
    );
}

export default function HomeStatistics({ totalUmkm, clusterCount, clusterCost }) {
    // The server can supply a fallback cluster count. A stored cost signals an available result.
    const hasClusterResult = clusterCost != null;
    const formattedCost = hasClusterResult
        ? String(clusterCost).replaceAll(',', '').replace('.', ',')
        : null;

    return (
        <section aria-labelledby="home-statistics-heading" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-2 mb-20 relative z-20">
            <h2 id="home-statistics-heading" className="sr-only">Statistik UMKM Dermo</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 stagger-children" id="stats-grid">
                <StatisticCard icon="catalog" badge="Publik" value={Number(totalUmkm).toLocaleString('id-ID')} label="UMKM di Katalog">
                    <p className="text-sm text-slate-600 mt-1 leading-relaxed">Usaha yang ditampilkan di katalog DERMORA.</p>
                </StatisticCard>

                <StatisticCard icon="cluster" badge="K-Modes" value={hasClusterResult ? clusterCount : null} label="Klaster UMKM">
                    <p className="text-sm text-slate-600 mt-1 leading-relaxed">Kelompok usaha dengan karakteristik serupa.</p>
                </StatisticCard>

                <StatisticCard icon="attributes" badge="Kategorikal" value={5} label="Atribut Clustering">
                    <p className="text-sm text-slate-600 mt-1 leading-relaxed">Jenis produk, jangkauan pasar, jenis layanan, legalitas, dan kepemilikan.</p>
                </StatisticCard>

                <StatisticCard icon="score" badge="K-Modes" value={formattedCost} label="Skor Dissimilarity">
                    <details className="group mt-1">
                        <summary className="inline-flex min-h-11 cursor-pointer items-center gap-1.5 rounded-md text-sm font-semibold text-[#1E5AA8] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]">
                            Arti skor
                            <svg aria-hidden="true" className="size-3.5 group-open:rotate-180" viewBox="0 0 16 16" fill="none" stroke="currentColor">
                                <path d="m4 6 4 4 4-4" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
                            </svg>
                        </summary>
                        <p className="text-sm leading-relaxed text-slate-600">{dissimilarityExplanation}</p>
                    </details>
                </StatisticCard>
            </div>
        </section>
    );
}
