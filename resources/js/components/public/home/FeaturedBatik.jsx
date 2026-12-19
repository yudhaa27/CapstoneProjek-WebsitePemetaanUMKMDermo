import { Link } from '@inertiajs/react';

const works = [
    { name: 'Batik Canting Mas', image: 'batik-product-2.png', category: 'Batik', height: 1422 },
    { name: 'Girilukisan Lawas', image: 'batik-product-3.png', category: 'Batik', height: 1199 },
    { name: 'Batik Indigofera Alam', image: 'batik-product-5.png', category: 'Batik', height: 635 },
    { name: 'Gerai Kriya Berkah', image: 'batik-product-4.png', category: 'Kriya & aksesori', height: 1067 },
];

const cardStyle = 'bg-white rounded-3xl border border-slate-100 shadow-[0_8px_30px_rgba(11,42,74,0.06)] overflow-hidden group hover:shadow-lg transition-shadow duration-300';
const imageStyle = 'w-full h-full object-cover motion-safe:group-hover:scale-105 motion-safe:transition-transform duration-700';
const badgeStyle = 'absolute top-4 left-4 bg-[#0B2A4A]/80 backdrop-blur-md text-white text-[11px] font-semibold uppercase tracking-wide px-3 py-1 rounded-full';

export default function FeaturedBatik({ images, urls }) {
    return (
        <section id="katalog-karya" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
            <div className="mb-8 anim-fade-up">
                <span className="inline-flex px-3 py-1 rounded-full bg-[#EAF3FB] text-[#1E5AA8] text-xs font-bold uppercase tracking-wider mb-2">
                    Karya lokal
                </span>
                <h2 className="font-serif-title text-3xl sm:text-4xl font-bold text-[#0B2A4A]">Karya Batik Dermo</h2>
                <p className="text-sm text-slate-600 mt-1.5 max-w-2xl">
                    Kenali motif, ragam kain, dan aksesori batik Dermo.
                </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children" id="catalog-grid">
                <article className={cardStyle + ' lg:col-span-2 flex flex-col md:flex-row anim-fade-up'}>
                    <div className="md:w-1/2 relative overflow-hidden bg-slate-900">
                        <img src={images["batik-product-1.png"]} alt="" width="800" height="600" loading="lazy" decoding="async" className="w-full h-64 md:h-full object-cover motion-safe:group-hover:scale-105 motion-safe:transition-transform duration-700" />
                        <span className={badgeStyle}>Batik tulis</span>
                    </div>
                    <div className="md:w-1/2 px-6 py-7 sm:p-8 flex flex-col justify-center items-start gap-5">
                        <h3 className="font-serif-title text-2xl font-bold text-[#0B2A4A] leading-tight">
                            Sentra Batik Tulis "Pagi Sore"
                        </h3>
                        <Link href={urls.catalog} className="inline-flex min-h-11 items-center px-5 rounded-full bg-[#1E5AA8] hover:bg-[#164785] active:bg-[#12386A] text-white text-sm font-semibold shadow-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#1E5AA8]">
                            Lihat Katalog UMKM
                        </Link>
                    </div>
                </article>

                {works.map(({ name, image, category, height }) => (
                    <article key={name} className={cardStyle + ' flex flex-col'}>
                        <div className="relative h-56 overflow-hidden bg-slate-100">
                            <img src={images[image]} alt="" width="800" height={height} loading="lazy" decoding="async" className={imageStyle} />
                            <span className={badgeStyle}>{category}</span>
                        </div>
                        <div className="flex flex-1 items-center justify-between gap-3 p-5 sm:p-6">
                            <h3 className="font-serif-title text-xl font-bold leading-tight text-[#0B2A4A]">{name}</h3>
                            <Link href={urls.catalog} aria-label="Buka Katalog UMKM" className="size-11 shrink-0 rounded-full bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center hover:bg-[#1E5AA8] hover:text-white active:bg-[#164785] transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#1E5AA8]">
                                <svg aria-hidden="true" className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </Link>
                        </div>
                    </article>
                ))}
            </div>
        </section>
    );
}
