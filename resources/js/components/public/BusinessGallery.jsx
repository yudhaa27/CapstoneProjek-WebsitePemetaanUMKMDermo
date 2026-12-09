import { useEffect, useState } from 'react';

export default function BusinessGallery({ gallery, category }) {
    const [current, setCurrent] = useState(0);
    const move = delta => setCurrent(index => (index + delta + gallery.length) % gallery.length);

    useEffect(() => {
        const handleArrow = event => {
            const delta = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
            if (delta) setCurrent(index => (index + delta + gallery.length) % gallery.length);
        };
        document.addEventListener('keydown', handleArrow);
        return () => document.removeEventListener('keydown', handleArrow);
    }, [gallery.length]);

    return (
        <div className="lg:col-span-6 p-6 sm:p-8 bg-[#F6F9FD] border-b lg:border-b-0 lg:border-r border-[#DCE7F2] flex flex-col justify-between">
            <div>

                <div className="relative aspect-[4/3] rounded-[24px] overflow-hidden bg-slate-900 shadow-md group">

                    {gallery.map((item, index) => (
                        <div className={"detail-slide-item absolute inset-0 transition-opacity duration-500 ease-in-out " + (index === current ? 'opacity-100 ' : 'opacity-0 pointer-events-none ') + (index === 0 ? 'z-10' : 'z-0')} key={item.src}
                            data-index={index}
                            data-caption={item.caption}
                            data-tag={item.tag}>
                            <img src={item.src} alt={item.caption}
                                className="w-full h-full object-cover" />

                            <div className="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/20 pointer-events-none"></div>
                        </div>
                    ))}

                    <div className="absolute top-4 left-4 z-20 flex flex-wrap items-center gap-2">

                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-white/95 backdrop-blur-md text-[#0B2A4A] shadow-sm">
                            {category ?? 'Kategori Umum'}
                        </span>

                        <span id="slide-tag-badge" className="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#0B2A4A]/90 text-white shadow-sm backdrop-blur-md">
                            {gallery[current].tag}
                        </span>
                    </div>

                    <div className="absolute top-4 right-4 z-20">
                        <span id="slide-counter-badge" className="px-3 py-1 rounded-full text-xs font-bold bg-slate-950/75 backdrop-blur-md text-white shadow-sm">
                            {current + 1} / {gallery.length}
                        </span>
                    </div>

                    <button type="button" id="btn-slide-prev" onClick={() => move(-1)} aria-label="Slide Sebelumnya"
                        className="absolute left-3.5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md hover:scale-105 transition-all">
                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="btn-slide-next" onClick={() => move(1)} aria-label="Slide Berikutnya"
                        className="absolute right-3.5 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg backdrop-blur-md hover:scale-105 transition-all">
                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <div className="absolute bottom-4 inset-x-4 z-20">
                        <p id="slide-caption-text" className="text-xs font-medium text-slate-100 bg-slate-950/60 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10 line-clamp-1">
                            {gallery[current].caption}
                        </p>
                    </div>
                </div>

                <div className="mt-4 flex items-center gap-3 overflow-x-auto pb-1 scrollbar-none">
                    {gallery.map((thumb, index) => (
                        <button type="button" onClick={() => setCurrent(index)}
                            className={"detail-thumb-btn relative w-20 sm:w-24 aspect-[4/3] rounded-xl overflow-hidden bg-slate-900 border-2 transition-all flex-shrink-0 " + (index === current ? 'border-[#1E5AA8] ring-4 ring-[#1E5AA8]/20 scale-102' : 'border-transparent opacity-60 hover:opacity-100')} key={thumb.src} aria-pressed={index === current}>
                            <img src={thumb.src} alt={'Thumbnail ' + (index + 1)} className="w-full h-full object-cover" />
                        </button>
                    ))}
                </div>
            </div>

            <div className="mt-4 pt-3 border-t border-[#E2EDF9] flex items-center justify-between text-[11px] text-slate-500">
                <span className="flex items-center gap-1.5">
                    <svg className="w-4 h-4 text-[#1E5AA8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Galeri Dokumentasi & Produk
                </span>
                <span className="text-slate-400">Klik thumbnail untuk berpindah slide</span>
            </div>
        </div>
    );
}
