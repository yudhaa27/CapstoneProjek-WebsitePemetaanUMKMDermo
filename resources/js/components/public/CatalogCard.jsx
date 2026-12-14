import { Link } from '@inertiajs/react';
import { useState } from 'react';
import { rememberCatalogOrigin } from '../../navigation/profileCatalogContext';

const focusClass = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const badgeText = 'line-clamp-2 wrap-anywhere text-xs leading-tight font-semibold';

export default function CatalogCard({ business, priority = false, catalogOrigin }) {
    const [failedPhoto, setFailedPhoto] = useState(null);
    const hasPhoto = business.photoUrl && business.photoUrl !== failedPhoto;
    const attributes = [
        ['Jangkauan pasar', business.marketReach, 'lokal'],
        ['Jenis layanan', business.serviceType, 'offline'],
        ['Legalitas', business.legality, 'terverifikasi'],
    ].filter(([, value, fallback]) => value?.trim() && value.trim().toLowerCase() !== fallback);

    return (
        <article className="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-[#DCE7F2] bg-white shadow-sm motion-safe:transition-colors hover:border-[#99BADD]">
            <div className="relative aspect-[16/10] overflow-hidden bg-[#EAF3FB]">
                {hasPhoto ? (
                    <img src={business.photoUrl} alt={'Foto ' + business.name}
                        loading={priority ? 'eager' : 'lazy'} fetchPriority={priority ? 'high' : undefined}
                        onError={() => setFailedPhoto(business.photoUrl)} className="block h-full w-full object-cover" />
                ) : (
                    <div aria-hidden="true" className="grid h-full place-items-center bg-gradient-to-br from-[#0B2A4A] to-[#1E5AA8]">
                        <span className="font-serif-title text-4xl font-bold text-white">{business.photoFallback}</span>
                    </div>
                )}

                {(business.category || business.cluster) && (
                    <div className="absolute inset-x-3 top-3 flex items-start justify-between gap-2">
                        {business.category && (
                            <span className="max-w-[48%] min-w-0 rounded-lg bg-white px-2.5 py-1 text-[#0B2A4A] shadow-sm">
                                <span className={badgeText}>{business.category}</span>
                            </span>
                        )}
                        {business.cluster && (
                            <span className="ml-auto inline-flex max-w-[48%] min-w-0 items-start gap-1.5 rounded-lg bg-white px-2.5 py-1 text-[#0B2A4A] shadow-sm">
                                <span aria-hidden="true" className={'mt-0.5 size-2 shrink-0 rounded-full ' + business.cluster.color} />
                                <span className={'min-w-0 ' + badgeText}>{business.cluster.label}</span>
                            </span>
                        )}
                    </div>
                )}
                {business.productType && (
                    <span className="absolute bottom-3 left-3 max-w-[calc(100%_-_1.5rem)] rounded-lg bg-[#0B2A4A] px-2.5 py-1 text-white">
                        <span className={badgeText}>{business.productType}</span>
                    </span>
                )}
            </div>

            <div className="flex-1 space-y-2.5 p-4 sm:p-5">
                <h2 className="font-serif-title line-clamp-2 wrap-anywhere text-xl leading-snug font-bold text-[#0B2A4A]">{business.name}</h2>
                {business.address && (
                    <div className="flex min-w-0 items-start gap-2 text-sm leading-snug text-slate-700">
                        <svg aria-hidden="true" className="mt-0.5 size-4 shrink-0 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657 12 22.314l-5.657-5.657a8 8 0 1 1 11.314 0Z" /><circle cx="12" cy="11" r="2.5" strokeWidth="2" /></svg>
                        <span className="line-clamp-2 min-w-0 wrap-anywhere">{business.address}</span>
                    </div>
                )}
                {business.description && (
                    <p className="line-clamp-2 wrap-anywhere text-sm leading-relaxed text-slate-600">{business.description}</p>
                )}
                {attributes.length > 0 && (
                    <dl className="space-y-1.5 rounded-xl border border-[#DCE7F2] bg-[#F6F9FD] px-3 py-2.5 text-xs text-slate-700">
                        {attributes.map(([label, value]) => (
                            <div key={label} className="grid grid-cols-2 gap-2">
                                <dt>{label}</dt>
                                <dd className="min-w-0 wrap-anywhere text-right font-semibold text-[#0B2A4A]">{value}</dd>
                            </div>
                        ))}
                    </dl>
                )}
            </div>

            <div className="flex flex-wrap items-center gap-x-2 border-t border-[#E2EDF9] bg-slate-50 px-4 py-2.5 sm:px-5">
                {business.whatsappUrl && (
                    <a href={business.whatsappUrl} target="_blank" rel="noopener noreferrer" aria-label={'WhatsApp: ' + business.name}
                        className={'inline-flex min-h-11 items-center rounded-lg px-1 text-xs font-semibold text-emerald-800 hover:underline ' + focusClass}>
                        WhatsApp
                    </a>
                )}
                <Link href={business.detailUrl} aria-label={'Lihat profil usaha: ' + business.name}
                    onSuccess={page => rememberCatalogOrigin(page, catalogOrigin)}
                    className={'ml-auto inline-flex min-h-11 items-center gap-1.5 rounded-xl bg-[#EAF3FB] px-3 text-xs font-semibold text-[#1E5AA8] hover:bg-[#1E5AA8] hover:text-white motion-safe:transition-colors ' + focusClass}>
                    Lihat profil usaha <span aria-hidden="true">→</span>
                </Link>
            </div>
        </article>
    );
}
