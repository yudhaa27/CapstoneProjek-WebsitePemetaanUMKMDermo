import { Link, usePage } from '@inertiajs/react';
import { useMemo, useRef, useState, useSyncExternalStore } from 'react';
import BusinessGallery from '../../components/public/BusinessGallery';
import { usePublicLeaflet } from '../../hooks/usePublicLeaflet';
import { readCatalogOrigin, subscribeToCatalogOrigin } from '../../navigation/profileCatalogContext';
import PublicLayout from '../../layouts/PublicLayout';
import './detail.css';

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const actionBase = 'inline-flex min-h-11 items-center justify-center rounded-xl border px-3.5 py-2 text-sm font-semibold motion-safe:transition-colors ' + focus;
const action = actionBase + ' border-[#DCE7F2] bg-white text-[#0B2A4A] hover:bg-[#EAF3FB]';
const primary = actionBase + ' border-transparent bg-[#1E5AA8] text-white hover:bg-[#164785]';
const heading = 'font-serif-title text-2xl leading-tight font-bold text-[#0B2A4A]';

function RelatedPhoto({ business }) {
    const [failed, setFailed] = useState(null);

    return (
        <div className="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-[#0B2A4A] to-[#1E5AA8]">
            {business.photoUrl && failed !== business.photoUrl ? (
                <img src={business.photoUrl} alt={'Foto ' + business.name} loading="lazy" className="h-full w-full object-cover"
                    onError={() => setFailed(business.photoUrl)} />
            ) : (
                <div aria-hidden="true" className="font-serif-title grid h-full place-items-center text-3xl font-bold text-white">{business.photoFallback}</div>
            )}
        </div>
    );
}

function parseCoordinate(value, maximum) {
    if (typeof value !== 'number' && (typeof value !== 'string' || !value.trim())) return null;
    const coordinate = Number(value);
    return Number.isFinite(coordinate) && Math.abs(coordinate) <= maximum ? coordinate : null;
}

function useValidLocation(location) {
    return useMemo(() => {
        const lat = parseCoordinate(location?.lat, 90);
        const lng = parseCoordinate(location?.lng, 180);
        return lat === null || lng === null ? null : { ...location, lat, lng };
    }, [location]);
}

function validWhatsAppLink(href) {
    if (typeof href !== 'string') return null;
    try {
        const url = new URL(href);
        return url.origin === 'https://wa.me' && !url.username && !url.password && /^\/\d+$/.test(url.pathname) ? href : null;
    } catch {
        return null;
    }
}

export default function Detail({ layout, business, location, gallery, related }) {
    const { urls } = layout;
    const page = usePage();
    const catalogUrl = useSyncExternalStore(
        subscribeToCatalogOrigin,
        () => readCatalogOrigin(page, urls.catalog),
        () => urls.catalog,
    );
    const validLocation = useValidLocation(location);
    const mapRef = useRef(null);
    usePublicLeaflet(mapRef, { location: validLocation, profile: true });

    const whatsappUrl = validWhatsAppLink(business.whatsappUrl);
    const attributes = [
        ['Jenis produk', business.productType],
        ['Jangkauan pasar', business.marketReach],
        ['Jenis layanan', business.serviceType],
        ['Legalitas', business.legality?.trim() || 'Informasi legalitas belum tersedia'],
        ['Status kepemilikan', business.ownership],
        ['Skala usaha', business.scale],
    ].filter(([, value]) => value?.trim());

    return (
        <PublicLayout layout={layout}>
            <div className="border-b border-[#DCE7F2] bg-white">
                <nav aria-label="Jejak navigasi" className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <ol className="flex min-w-0 flex-wrap items-center gap-x-2 text-xs text-slate-600 sm:text-sm">
                        <li><Link href={urls.home} className={'inline-flex min-h-11 items-center rounded-sm hover:underline ' + focus}>Beranda</Link></li>
                        <li aria-hidden="true">/</li>
                        <li><Link href={catalogUrl} className={'inline-flex min-h-11 items-center rounded-sm hover:underline ' + focus}>Katalog UMKM</Link></li>
                        <li aria-hidden="true">/</li>
                        <li aria-current="page" className="py-1 font-semibold text-[#0B2A4A]">Profil usaha</li>
                    </ol>
                </nav>
            </div>

            <div className="mx-auto max-w-7xl space-y-7 px-4 py-5 sm:space-y-9 sm:px-6 sm:py-7 lg:px-8">
                <article className="overflow-hidden rounded-2xl border border-[#DCE7F2] bg-white shadow-sm sm:rounded-3xl">
                    <header className="border-b border-[#DCE7F2] px-4 py-4 sm:px-6 sm:py-5 lg:px-8">
                        <div className="flex flex-wrap items-center gap-2 text-sm font-semibold text-[#1E5AA8]">
                            <span>Usaha di Kelurahan Dermo</span>
                            {business.category && <span className="max-w-full wrap-anywhere rounded-full bg-[#EAF3FB] px-2.5 py-1 text-xs text-[#0B2A4A]">{business.category}</span>}
                        </div>
                        <h1 className="font-serif-title mt-1 wrap-anywhere text-3xl leading-tight font-bold text-[#0B2A4A] sm:text-4xl">{business.name}</h1>
                        {business.address && (
                            <p className="mt-1.5 wrap-anywhere text-sm leading-relaxed text-slate-700"><span className="font-semibold">Alamat:</span> {business.address}</p>
                        )}
                    </header>

                    <div className="grid lg:grid-cols-2">
                        <BusinessGallery key={business.id} gallery={gallery} name={business.name} />
                        <div className="min-w-0 space-y-5 p-4 sm:p-6 lg:p-8">
                            <section aria-labelledby="business-about">
                                <h2 id="business-about" className={heading}>Tentang usaha ini</h2>
                                <p className="mt-2 whitespace-pre-line wrap-anywhere text-sm leading-relaxed text-slate-700">{business.description?.trim() || 'Deskripsi usaha belum tersedia.'}</p>
                            </section>

                            <section aria-labelledby="business-attributes" className="border-t border-[#DCE7F2] pt-4">
                                <h2 id="business-attributes" className={heading}>Karakteristik usaha</h2>
                                <dl className="mt-3 grid gap-2.5 sm:grid-cols-2">
                                    {attributes.map(([label, value]) => (
                                        <div key={label} className="min-w-0 rounded-xl border border-[#DCE7F2] bg-[#F6F9FD] px-3 py-2.5">
                                            <dt className="text-xs font-semibold text-slate-700">{label}</dt>
                                            <dd className="mt-0.5 wrap-anywhere text-sm font-semibold text-[#0B2A4A]">{value}</dd>
                                        </div>
                                    ))}
                                </dl>
                                {business.cluster && (
                                    <div className="mt-3 rounded-xl border border-[#DCE7F2] bg-[#F6F9FD] px-3 py-2.5">
                                        <p className="text-xs font-semibold text-slate-700">Kelompok usaha</p>
                                        <p className="mt-1 flex min-w-0 items-start gap-2 text-sm font-semibold text-[#0B2A4A]">
                                            <span aria-hidden="true" className={'mt-1.5 size-2.5 shrink-0 rounded-full ' + business.cluster.color} />
                                            <span className="min-w-0 wrap-anywhere">{business.cluster.label}</span>
                                        </p>
                                        <p className="mt-1 text-xs leading-relaxed text-slate-700">Kelompok usaha dibentuk berdasarkan kesamaan karakteristik usaha menggunakan metode K-Modes.</p>
                                    </div>
                                )}
                            </section>

                            <div className="flex flex-wrap gap-2 border-t border-[#DCE7F2] pt-4">
                                {whatsappUrl && <a href={whatsappUrl} target="_blank" rel="noopener noreferrer" className={primary}>Hubungi via WhatsApp</a>}
                                {validLocation && <a href="#lokasi-peta" className={action}>Lihat lokasi di peta</a>}
                                <Link href={catalogUrl} className={action}><span aria-hidden="true" className="mr-1.5">←</span>Kembali ke katalog</Link>
                            </div>
                        </div>
                    </div>
                </article>

                <section id="lokasi-peta" aria-labelledby="business-location" className="scroll-mt-24 space-y-4 rounded-2xl border border-[#DCE7F2] bg-white p-4 shadow-sm sm:p-6 lg:px-8">
                    <div className="flex flex-wrap items-start justify-between gap-3">
                        <h2 id="business-location" className={heading}>Lokasi usaha</h2>
                        <div className="flex flex-wrap gap-2">
                            {validLocation && (
                                <a href={`https://www.google.com/maps/search/?api=1&query=${validLocation.lat},${validLocation.lng}`}
                                    target="_blank" rel="noopener noreferrer" className={action}>
                                    Buka di Google Maps
                                </a>
                            )}
                            <a href={urls.map} className={action}>Buka Peta UMKM</a>
                        </div>
                    </div>
                    {validLocation ? (
                        <div ref={mapRef} id="umkm-location-map" role="region" aria-label="Peta lokasi usaha" className="isolate h-80 w-full overflow-hidden rounded-xl border border-[#DCE7F2] bg-[#F6F9FD] sm:h-96" />
                    ) : <p className="text-sm text-slate-700">Lokasi usaha belum tersedia di peta.</p>}
                </section>

                {related.length > 0 && (
                    <section aria-labelledby="business-related" className="space-y-3">
                        <div className="flex flex-wrap items-start justify-between gap-2">
                            <h2 id="business-related" className={heading}>Usaha lain dalam kategori ini</h2>
                            <Link href={business.categoryUrl} className={action}>Lihat kategori ini</Link>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-3">
                            {related.map(rel => (
                                <article key={rel.id} className="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-[#DCE7F2] bg-white shadow-sm">
                                    <RelatedPhoto business={rel} />
                                    <div className="flex-1 space-y-1 p-4">
                                        <h3 className="font-serif-title wrap-anywhere text-lg leading-snug font-bold text-[#0B2A4A]">{rel.name}</h3>
                                        <p className="line-clamp-2 wrap-anywhere text-sm text-slate-700">{rel.description || rel.address}</p>
                                    </div>
                                    <div className="px-4 pb-4">
                                        <Link href={rel.detailUrl} aria-label={'Lihat profil usaha: ' + rel.name} className={action}>Lihat profil usaha</Link>
                                    </div>
                                </article>
                            ))}
                        </div>
                    </section>
                )}
            </div>
        </PublicLayout>
    );
}
