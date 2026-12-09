const information = [
    ['Informasi Profil UMKM', 'Kenali produk atau layanan dari profil usaha di katalog.'],
    ['Pemetaan Lokasi Usaha', 'Lihat lokasi UMKM yang memiliki titik di peta.'],
    ['Pengelompokan Karakteristik Usaha', 'Lihat kelompok usaha berdasarkan kesamaan karakteristik.'],
];

export default function HomeCallToAction({ urls }) {
    return (
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div className="bg-gradient-to-r from-[#0B2A4A] via-[#123E75] to-[#1E5AA8] rounded-[2.5rem] p-6 sm:p-12 lg:p-14 text-white shadow-xl relative overflow-hidden anim-scale-in">
                <div className="absolute inset-0 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-5 pointer-events-none"></div>
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                    <div className="lg:col-span-7 space-y-4">
                        <span className="text-xs font-bold tracking-wider uppercase text-blue-100 bg-white/10 px-3.5 py-1.5 rounded-full border border-white/20 inline-block">
                            UMKM Kelurahan Dermo
                        </span>
                        <h2 className="font-serif-title text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                            Lebih Dekat dengan Usaha Lokal Dermo.
                        </h2>
                        <p className="text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">
                            Kenali profil usaha, temukan lokasinya, dan dukung potensi ekonomi masyarakat Kelurahan Dermo.
                        </p>
                        <div className="pt-2 flex flex-wrap items-center gap-3">
                            <a href={urls.catalog} className="inline-flex min-h-11 items-center px-6 py-2.5 rounded-full bg-white text-[#0B2A4A] font-bold text-sm shadow-sm hover:bg-[#EAF3FB] active:bg-blue-100 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                                Jelajahi UMKM
                            </a>
                            <a href={urls.map} className="inline-flex min-h-11 items-center px-6 py-2.5 rounded-full border border-white/50 hover:bg-white/10 active:bg-white/20 text-white font-semibold text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                                Lihat Peta Persebaran
                            </a>
                        </div>
                    </div>

                    <ul className="lg:col-span-5 space-y-3">
                        {information.map(([title, description]) => (
                            <li key={title} className="p-4 rounded-2xl bg-white/10 border border-white/20 flex items-center gap-3">
                                <span aria-hidden="true" className="size-8 rounded-xl bg-sky-300/20 text-sky-100 grid place-items-center font-bold shrink-0">✓</span>
                                <div>
                                    <h3 className="text-sm font-bold">{title}</h3>
                                    <p className="text-sm leading-snug text-blue-100 mt-1">{description}</p>
                                </div>
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
        </section>
    );
}
