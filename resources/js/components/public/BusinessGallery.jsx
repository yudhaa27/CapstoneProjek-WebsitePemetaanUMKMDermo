import { useState } from 'react';

const focus = 'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#1E5AA8]';
const arrow = 'absolute top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-slate-200 bg-white text-2xl leading-none text-[#0B2A4A] shadow-sm hover:bg-[#EAF3FB] motion-safe:transition-colors ' + focus;

function describePhoto(photo, name) {
    const path = new URL(photo.src, 'https://profile.invalid').pathname;
    if (photo.tag === 'FOTO UTAMA' && path.includes('/storage/')) {
        return { label: 'Foto unggahan usaha', alt: 'Foto unggahan ' + name };
    }
    if (path.includes('/images/')) {
        return { label: 'Foto kontekstual Kelurahan Dermo', alt: 'Foto kontekstual Kelurahan Dermo' };
    }
    return { label: 'Foto pada profil', alt: 'Foto pada profil usaha' };
}

export default function BusinessGallery({ gallery, name }) {
    const [index, setIndex] = useState(0);
    const [failed, setFailed] = useState(() => new Set());
    const photos = (gallery ?? []).filter(item => typeof item?.src === 'string' && URL.canParse(item.src, 'https://profile.invalid') && item.src.trim());
    const current = Math.min(index, Math.max(0, photos.length - 1));
    const photo = photos[current];
    const description = photo && describePhoto(photo, name);
    const canNavigate = photos.length > 1;
    const available = photo && !failed.has(photo.src);

    function move(delta) {
        if (canNavigate) setIndex(value => (value + delta + photos.length) % photos.length);
    }

    function handleKeyboard(event) {
        if (!canNavigate || (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight')) return;
        event.preventDefault();
        move(event.key === 'ArrowLeft' ? -1 : 1);
    }

    function markFailed(src) {
        setFailed(previous => previous.has(src) ? previous : new Set([...previous, src]));
    }

    return (
        <section aria-labelledby="business-gallery" onKeyDown={handleKeyboard}
            className="min-w-0 border-b border-[#DCE7F2] bg-[#F6F9FD] p-4 sm:p-6 lg:border-r lg:border-b-0 lg:p-8">
            <div className="mb-2.5 flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="business-gallery" className="font-serif-title text-2xl font-bold text-[#0B2A4A]">Galeri foto</h2>
                {photo && <p id="slide-counter-badge" className="text-xs font-semibold text-slate-700">{current + 1} / {photos.length}</p>}
            </div>
            <figure>
                <div className="relative aspect-[4/3] overflow-hidden rounded-xl border border-[#DCE7F2] bg-[#EAF3FB]">
                    {available ? (
                        <img key={photo.src} src={photo.src} alt={description.alt} loading="eager"
                            fetchPriority={current === 0 ? 'high' : undefined} onError={() => markFailed(photo.src)}
                            className="block h-full w-full object-cover" />
                    ) : (
                        <div className="grid h-full place-items-center px-14 text-center text-sm font-medium text-slate-700">Foto belum tersedia.</div>
                    )}
                    {canNavigate && (
                        <>
                            <button type="button" id="btn-slide-prev" onClick={() => move(-1)} aria-label="Foto sebelumnya" className={arrow + ' left-2'}>
                                <span aria-hidden="true">‹</span>
                            </button>
                            <button type="button" id="btn-slide-next" onClick={() => move(1)} aria-label="Foto berikutnya" className={arrow + ' right-2'}>
                                <span aria-hidden="true">›</span>
                            </button>
                        </>
                    )}
                </div>
                {description && (
                    <figcaption id="slide-tag-badge" aria-live="polite" className="relative mt-2 wrap-anywhere text-xs font-medium text-slate-700">
                        <span className="sr-only">Foto {current + 1} dari {photos.length}. </span>
                        {description.label}{!available && ' · Foto belum bisa dimuat.'}
                    </figcaption>
                )}
            </figure>

            {canNavigate && (
                <>
                    <div className="mt-2.5 flex gap-2 overflow-x-auto pb-1" role="group" aria-label="Pilihan foto">
                        {photos.map((item, photoIndex) => (
                            <button key={item.src + '-' + photoIndex} type="button" onClick={() => setIndex(photoIndex)}
                                aria-label={`Tampilkan foto ${photoIndex + 1}: ${describePhoto(item, name).label}`}
                                aria-pressed={photoIndex === current}
                                className={`detail-thumb-btn relative aspect-[4/3] w-18 min-h-11 shrink-0 overflow-hidden rounded-lg border-2 bg-[#EAF3FB] sm:w-20 ${focus} ${photoIndex === current ? 'border-[#1E5AA8]' : 'border-transparent hover:border-slate-400'}`}>
                                {!failed.has(item.src) && <img src={item.src} alt="" loading="lazy" onError={() => markFailed(item.src)} className="h-full w-full object-cover" />}
                                {failed.has(item.src) && <span aria-hidden="true" className="absolute inset-0 grid place-items-center text-xs text-slate-700">{photoIndex + 1}</span>}
                            </button>
                        ))}
                    </div>
                    <p className="mt-1.5 text-xs leading-relaxed text-slate-700">Pilih foto untuk melihatnya lebih besar.</p>
                </>
            )}
        </section>
    );
}
