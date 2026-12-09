import { Link } from '@inertiajs/react';
import { useRef, useState } from 'react';

const destinations = [
    { key: 'home', route: 'public.home', label: 'Beranda' },
    { key: 'map', route: 'public.map', label: 'Peta UMKM' },
    { key: 'catalog', route: 'public.list', label: 'Katalog UMKM' },
];

const focusStyle = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const activeStyle = 'bg-[#EAF3FB] text-[#1E5AA8]';
const inactiveStyle = 'text-slate-700 hover:bg-[#F2F7FC] hover:text-[#0B2A4A]';

function NavigationLinks({ urls, currentRoute, mobile, onNavigate }) {
    const shape = mobile ? 'justify-start rounded-xl px-4' : 'justify-center rounded-full px-3 xl:px-4';

    return destinations.map(({ key, route, label }) => {
        const isCurrentPage = currentRoute === route;
        const isCatalogDetail = key === 'catalog' && currentRoute === 'public.detail';

        return (
            <Link
                key={key}
                href={urls[key]}
                aria-current={isCurrentPage ? 'page' : isCatalogDetail ? 'location' : undefined}
                onClick={onNavigate}
                className={'flex min-h-11 items-center whitespace-nowrap text-sm font-semibold motion-safe:transition-colors active:bg-[#DCE8F5] ' +
                    shape + ' ' + focusStyle + ' ' + (isCurrentPage || isCatalogDetail ? activeStyle : inactiveStyle)}
            >
                {label}
            </Link>
        );
    });
}

function ManagementLink({ urls, authenticated, mobile }) {
    const shape = mobile ? 'rounded-xl px-4' : 'rounded-full border px-4';
    const colors = authenticated
        ? 'border-transparent bg-[#1E5AA8] text-white hover:bg-[#164785] active:bg-[#12386A]'
        : 'border-[#DCE8F5] text-[#0B2A4A] hover:bg-[#F2F7FC] active:bg-[#EAF3FB]';

    return (
        <a
            href={authenticated ? urls.dashboard : urls.login}
            className={'inline-flex min-h-11 items-center gap-2 whitespace-nowrap text-sm font-semibold motion-safe:transition-colors ' +
                shape + ' ' + colors + ' ' + focusStyle}
        >
            <svg aria-hidden="true" className="size-4 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                {authenticated
                    ? <path strokeLinecap="round" strokeLinejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    : <path strokeLinecap="round" strokeLinejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2"/>}
            </svg>
            {authenticated ? 'Panel Admin' : 'Masuk Pengelola'}
        </a>
    );
}

export default function PublicNavbar({ urls, logo, authenticated, currentRoute }) {
    const [menuOpen, setMenuOpen] = useState(false);
    const toggleRef = useRef(null);

    function closeMobileMenu() {
        setMenuOpen(false);
        toggleRef.current?.focus();
    }

    function handleKeyDown(event) {
        if (event.key === 'Escape' && menuOpen && toggleRef.current?.getClientRects().length) {
            event.preventDefault();
            closeMobileMenu();
        }
    }

    return (
        <header onKeyDown={handleKeyDown} className="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E2EDF9]">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex min-h-20 items-center justify-between gap-3">
                    <Link href={urls.home} onClick={() => setMenuOpen(false)} className={'flex min-w-0 items-center gap-2.5 rounded-xl sm:gap-3 ' + focusStyle}>
                        <img src={logo} alt="" width="500" height="500" className="size-11 shrink-0 object-contain" />
                        <div>
                            <span className="block text-xl font-extrabold leading-tight tracking-tight text-[#0B2A4A]">DERMORA</span>
                            <span className="block text-[11px] font-semibold leading-snug text-[#1E5AA8] sm:whitespace-nowrap sm:text-xs">Dermo Mapping & Business Area</span>
                        </div>
                    </Link>

                    <nav aria-label="Navigasi utama" className="hidden lg:flex items-center gap-1 xl:gap-2">
                        <NavigationLinks urls={urls} currentRoute={currentRoute} />
                    </nav>

                    <div className="hidden lg:block">
                        <ManagementLink urls={urls} authenticated={authenticated} />
                    </div>

                    <button
                        type="button"
                        ref={toggleRef}
                        onClick={() => setMenuOpen(open => !open)}
                        aria-expanded={menuOpen}
                        aria-controls="mobile-menu"
                        aria-label={menuOpen ? 'Tutup menu' : 'Buka menu'}
                        className={'grid size-11 shrink-0 place-items-center rounded-xl text-[#0B2A4A] hover:bg-[#F2F7FC] active:bg-[#DCE8F5] motion-safe:transition-colors lg:hidden ' + focusStyle}
                    >
                        <svg aria-hidden="true" className="size-6" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor">
                            <path strokeLinecap="round" d={menuOpen ? 'M6 18 18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'} />
                        </svg>
                    </button>
                </div>

                <div
                    id="mobile-menu"
                    inert={!menuOpen}
                    className={'grid motion-safe:transition-[grid-template-rows] motion-safe:duration-200 lg:hidden ' +
                        (menuOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]')}
                >
                    <div className="min-h-0 overflow-hidden">
                        <nav aria-label="Navigasi utama" className="max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-[#E2EDF9] px-1 py-3">
                            <div className="space-y-1">
                                <NavigationLinks urls={urls} currentRoute={currentRoute} mobile onNavigate={closeMobileMenu} />
                            </div>
                            <div className="mt-2 pt-2 border-t border-[#E2EDF9]">
                                <ManagementLink urls={urls} authenticated={authenticated} mobile />
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    );
}
