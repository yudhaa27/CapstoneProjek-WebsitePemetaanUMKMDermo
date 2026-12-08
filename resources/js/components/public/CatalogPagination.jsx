import PublicLink from './PublicLink';

const styles = {
    "mobileDisabled": "inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 cursor-not-allowed leading-5 rounded-md dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600",
    "mobileLink": "inline-flex items-center px-4 py-2 text-sm font-medium text-gray-800 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-700 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-800 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-200 dark:focus:border-blue-700 dark:active:bg-gray-700 dark:active:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-900 dark:hover:text-gray-200",
    "previousDisabled": "inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-l-md leading-5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400",
    "nextDisabled": "inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-r-md leading-5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400",
    "previousLink": "inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md leading-5 hover:text-gray-400 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:active:bg-gray-700 dark:focus:border-blue-800 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-gray-300",
    "nextLink": "inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md leading-5 hover:text-gray-400 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:active:bg-gray-700 dark:focus:border-blue-800 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-gray-300",
    "dots": "inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300",
    "current": "inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-gray-200 border border-gray-300 cursor-default leading-5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300",
    "page": "inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-700 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-300 dark:active:bg-gray-700 dark:focus:border-blue-800 hover:bg-gray-100 dark:hover:bg-gray-900"
};

function Direction({ next, url, label }) {
    const direction = next ? 'next' : 'prev';
    const icon = (
        <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            {next ? <path fillRule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clipRule="evenodd" /> : <path fillRule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clipRule="evenodd" />}
        </svg>
    );
    if (!url) {
        return (
            <span aria-disabled="true" aria-label={label}>
                <span className={next ? styles.nextDisabled : styles.previousDisabled} aria-hidden="true">{icon}</span>
            </span>
        );
    }
    return <PublicLink group="catalog" href={url} rel={direction} className={next ? styles.nextLink : styles.previousLink} aria-label={label}>{icon}</PublicLink>;
}

function MobileDirection({ url, label, direction }) {
    return url
        ? <PublicLink group="catalog" href={url} rel={direction} className={styles.mobileLink}>{label}</PublicLink>
        : <span className={styles.mobileDisabled}>{label}</span>;
}

export default function CatalogPagination({ pagination }) {
    const { labels, previousUrl, nextUrl, pages, currentPage, firstItem, lastItem, count, total } = pagination;
    return (
        <nav role="navigation" aria-label={labels.navigation}>
            <div className="flex gap-2 items-center justify-between sm:hidden">
                <MobileDirection url={previousUrl} label={labels.previous} direction="prev" />
                <MobileDirection url={nextUrl} label={labels.next} direction="next" />
            </div>
            <div className="hidden sm:flex-1 sm:flex sm:gap-2 sm:items-center sm:justify-between">
                <div>
                    <p className="text-sm text-gray-700 leading-5 dark:text-gray-600">
                        {labels.showing}{' '}
                        {firstItem ? (
                            <><span className="font-medium">{firstItem}</span>{' '}{labels.to}{' '}<span className="font-medium">{lastItem}</span></>
                        ) : count}
                        {' '}{labels.of}{' '}<span className="font-medium">{total}</span>{' '}{labels.results}
                    </p>
                </div>
                <div>
                    <span className="inline-flex rtl:flex-row-reverse shadow-sm rounded-md">
                        <Direction url={previousUrl} label={labels.previous} />
                        {pages.map(({ page, url, label }, index) => {
                            if (!url) return <span key={'separator-' + index} aria-disabled="true"><span className={styles.dots}>{page}</span></span>;
                            if (page === currentPage) return <span key={page} aria-current="page"><span className={styles.current}>{page}</span></span>;
                            return <PublicLink group="catalog" key={page} href={url} className={styles.page} aria-label={label}>{page}</PublicLink>;
                        })}
                        <Direction next url={nextUrl} label={labels.next} />
                    </span>
                </div>
            </div>
        </nav>
    );
}
