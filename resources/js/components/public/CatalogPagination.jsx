import { Link } from '@inertiajs/react';

const controlClass = 'inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border px-2.5 text-sm font-semibold ';
const availableClass = 'border-[#DCE7F2] bg-white text-[#0B2A4A] hover:border-[#1E5AA8] hover:bg-[#EAF3FB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8] motion-safe:transition-colors';
const disabledClass = 'border-slate-200 bg-slate-50 text-slate-600';

function Direction({ url, label, direction, visitFeedback }) {
    return url
        ? <Link href={url} rel={direction} {...visitFeedback} className={controlClass + availableClass}>{label}</Link>
        : <span aria-disabled="true" className={controlClass + disabledClass}>{label}</span>;
}

export default function CatalogPagination({ pagination, visitFeedback }) {
    const { previousUrl, nextUrl, pages, currentPage, lastPage } = pagination;
    const displayed = pages
        .filter(({ page, url }) => url && (+page === 1 || +page === lastPage || Math.abs(+page - currentPage) <= 1))
        .map(entry => ({ ...entry, page: Number(entry.page) }));

    return (
        <nav aria-label="Navigasi halaman katalog" className="flex flex-wrap items-center justify-between gap-2 sm:justify-center">
            <Direction url={previousUrl} label="Sebelumnya" direction="prev" visitFeedback={visitFeedback} />
            <span aria-current="page" className="px-1 text-xs font-semibold text-[#0B2A4A] sm:hidden">Halaman {currentPage} dari {lastPage}</span>
            <div className="hidden flex-wrap items-center gap-1.5 sm:flex">
                {displayed.map(({ page, url }, index) => (
                    <div key={page} className="flex items-center gap-1.5">
                        {index > 0 && page > displayed[index - 1].page + 1 && <span aria-hidden="true" className="px-1 text-slate-600">…</span>}
                        {page === currentPage ? (
                            <span aria-current="page" aria-label={'Halaman ' + page} className={controlClass + 'border-[#1E5AA8] bg-[#EAF3FB] text-[#0B2A4A]'}>{page}</span>
                        ) : (
                            <Link href={url} aria-label={'Halaman ' + page} {...visitFeedback} className={controlClass + availableClass}>{page}</Link>
                        )}
                    </div>
                ))}
            </div>
            <Direction url={nextUrl} label="Berikutnya" direction="next" visitFeedback={visitFeedback} />
        </nav>
    );
}
