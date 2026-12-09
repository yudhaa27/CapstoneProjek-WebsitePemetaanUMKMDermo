const source = 'https://kel-dermo.kedirikota.go.id';

const activities = [
    {
        id: 'potensi-batik-dermo',
        title: 'Batik Dermo',
        category: 'Kerajinan Lokal',
        color: 'text-sky-200',
        description: 'Keseharian dan gotong royong warga menginspirasi motif Batik Dermo.',
        slug: 'batik-dermo',
        photo: 'dermo-batik.jpg',
        alt: 'Manekin mengenakan batik di dekat pajangan kain dan tas bermotif',
        width: 1024,
        height: 1010,
        layout: 'min-h-80 sm:min-h-96 md:col-span-7',
        crop: 'object-[50%_43%]',
        shade: 0.78,
    },
    {
        id: 'potensi-zero-waste',
        title: 'Inovasi ZeroWaste',
        category: 'Peduli Lingkungan',
        color: 'text-emerald-200',
        description: 'Warga mengurangi sampah lewat bank sampah, pengomposan, dan edukasi lingkungan.',
        slug: 'zerowaste',
        photo: 'dermo-zero-waste.jpg',
        alt: 'Deretan bibit dalam kantong tanam dan pot bekas',
        width: 1200,
        height: 800,
        layout: 'min-h-80 sm:min-h-96 md:col-span-5',
        crop: 'object-[50%_42%]',
        shade: 0.72,
    },
    {
        id: 'kegiatan-kkn-dermo',
        title: 'Kolaborasi Mahasiswa KKN-T UNP Kediri',
        category: 'Pemberdayaan Masyarakat',
        color: 'text-sky-200',
        description: 'Kelurahan menyambut mahasiswa untuk program ekonomi kreatif, lingkungan, dan edukasi warga.',
        slug: 'semangat-kolaborasi-kelurahan-dermo-sambut-mahasiswa-kkn-t-unp-kediri-2026',
        photo: 'dermo-kkn-unp.jpg',
        alt: 'Mahasiswa berjaket biru berfoto bersama peserta penyambutan di aula',
        width: 960,
        height: 720,
        crop: 'object-[50%_72%]',
        shade: 0.67,
    },
    {
        id: 'kegiatan-voli-dermo',
        title: 'Turnamen Bola Voli Antar-RT',
        category: 'Solidaritas Warga',
        color: 'text-amber-200',
        description: 'Warga Dermo menyambut HUT ke-81 RI lewat turnamen voli antar-RT.',
        slug: 'semarak-hut-ri-ke-81-lurah-dermo-resmi-buka-turnamen-bola-voli-antar-rt',
        photo: 'dermo-voli-antar-rt.jpg',
        alt: 'Panitia berseragam kuning berfoto bersama di lapangan',
        width: 960,
        height: 640,
        crop: 'object-[50%_57%]',
        shade: 0.72,
    },
    {
        id: 'kegiatan-musrenbang-dermo',
        title: 'Musrenbang dan Musbangkel',
        category: 'Pembangunan Kelurahan',
        color: 'text-rose-200',
        description: 'Forum warga untuk mengusulkan prioritas pembangunan Dermo tahun anggaran 2027.',
        slug: 'memperkuat-sinergi-kelurahan-dermo-sukses-gelar-musrenbang-dan-musbangkel-2027',
        photo: 'dermo-musrenbang-musbangkel.jpg',
        alt: 'Panel forum duduk di depan spanduk Musrenbang dan Musbangkel',
        width: 960,
        height: 720,
        crop: 'object-[50%_58%]',
        shade: 0.69,
    },
];

export default function DermoActivities({ images }) {
    return (
        <section id="potensi-aktivitas-dermo" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-6 mb-7 sm:mb-9 anim-fade-up">
                <div>
                    <span className="inline-flex px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                        Potensi &amp; Kegiatan
                    </span>
                    <h2 className="font-serif-title text-3xl sm:text-4xl font-bold leading-tight text-[#0B2A4A]">
                        Potensi dan Aktivitas Kelurahan Dermo
                    </h2>
                    <p className="text-sm text-slate-600 mt-2 max-w-xl leading-relaxed">
                        Kenali usaha, karya, dan kegiatan warga yang mencerminkan kreativitas serta semangat kebersamaan Kelurahan Dermo.
                    </p>
                </div>
                <a href={source + '/'} className="inline-flex min-h-11 w-fit shrink-0 items-center gap-2 rounded-md text-sm font-semibold text-[#1E5AA8] hover:text-[#164785] hover:underline focus-visible:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]">
                    <span>Situs Kelurahan Dermo</span>
                    <svg aria-hidden="true" className="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M7 17 17 7M7 7h10v10"/></svg>
                </a>
            </div>

            <div id="bento-grid" className="grid grid-cols-1 md:grid-cols-12 gap-5">
                {activities.map(({ id, title, category, color, description, slug, photo, alt, width, height, layout, crop, shade }) => (
                    <a
                        key={id}
                        href={source + '/' + slug}
                        aria-labelledby={id}
                        aria-describedby={id + '-description'}
                        style={{ '--bento-shade': shade }}
                        className={'bento-item relative isolate grid items-end overflow-hidden rounded-3xl bg-slate-900 ' + (layout ?? 'min-h-72 md:col-span-4')}
                    >
                        <img
                            src={images[photo]}
                            alt={alt}
                            width={width}
                            height={height}
                            loading="lazy"
                            decoding="async"
                            className={'absolute inset-0 -z-10 h-full w-full object-cover ' + crop}
                        />
                        <div className="bento-copy relative px-5 py-5 sm:px-6 sm:py-6 lg:px-7">
                            <p className={'text-[11px] font-bold uppercase leading-snug tracking-wider ' + color}>{category}</p>
                            <h3 id={id} className="font-serif-title text-xl lg:text-2xl font-bold leading-tight text-white mt-1">{title}</h3>
                            <p id={id + '-description'} className="max-w-prose mt-1.5 text-sm leading-relaxed text-slate-100">{description}</p>
                        </div>
                    </a>
                ))}
            </div>
        </section>
    );
}
