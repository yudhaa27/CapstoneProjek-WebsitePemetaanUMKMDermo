import PublicLink from './PublicLink';
import { useState } from 'react';

const active = 'text-[#1E5AA8] bg-[#EAF3FB]';
const inactive = 'text-slate-600 hover:text-[#0B2A4A] hover:bg-[#F2F7FC]';

export default function PublicNavbar({ urls, logo, authenticated, currentRoute }) {
    const [menuOpen, setMenuOpen] = useState(false);
    const navClass = route => currentRoute === route ? active : inactive;

    return (
        <header className="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E2EDF9] transition-all">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-20">

                        <PublicLink group="home" href={urls.home} onClick={() => setMenuOpen(false)} className="flex items-center gap-3.5">
                            <img src={logo} alt="" width="500" height="500" className="size-11 shrink-0 object-contain" />
                            <div>
                                <span className="text-xl font-extrabold text-[#0B2A4A] tracking-tight block leading-tight">UMKM Dermo</span>
                                <span className="text-xs font-semibold text-[#1E5AA8] block leading-none">Kel. Dermo • Kota Kediri</span>
                            </div>
                        </PublicLink>

                        <nav className="hidden md:flex items-center gap-2">
                            <PublicLink group="home" href={urls.home} onClick={() => setMenuOpen(false)} className={"px-4 py-2 rounded-full text-sm font-semibold transition-colors " + navClass("public.home")}>
                                Beranda
                            </PublicLink>
                            <PublicLink group="map" href={urls.map} onClick={() => setMenuOpen(false)} className={"px-4 py-2 rounded-full text-sm font-semibold transition-colors " + navClass("public.map")}>
                                Peta Persebaran
                            </PublicLink>
                            <PublicLink group="catalog" href={urls.catalog} onClick={() => setMenuOpen(false)} className={"px-4 py-2 rounded-full text-sm font-semibold transition-colors " + navClass("public.list")}>
                                Katalog UMKM
                            </PublicLink>
                        </nav>

                        <div className="hidden md:flex items-center gap-3">
                            {authenticated ? (
                                <a href={urls.dashboard} className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold bg-[#1E5AA8] hover:bg-[#164785] text-white shadow-md shadow-[#1E5AA8]/20 transition">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    Panel Admin
                                </a>
                            ) : (
                                <a href={urls.login} className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold text-[#0B2A4A] hover:text-[#0B2A4A] hover:bg-[#EAF3FB]/60 border border-slate-200/90 transition">
                                    <svg className="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                    Login Pengelola
                                </a>
                            )}
                        </div>

                        <button type="button" onClick={() => setMenuOpen(!menuOpen)} aria-expanded={menuOpen} aria-controls="mobile-menu" className="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100" aria-label="Toggle Menu">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>

                    <div id="mobile-menu" className={(menuOpen ? '' : 'hidden ') + 'md:hidden border-t border-slate-200 py-4 space-y-2'}>
                        <PublicLink group="home" href={urls.home} onClick={() => setMenuOpen(false)} className="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-100">Beranda</PublicLink>
                        <PublicLink group="map" href={urls.map} onClick={() => setMenuOpen(false)} className="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-100">Peta Persebaran</PublicLink>
                        <PublicLink group="catalog" href={urls.catalog} onClick={() => setMenuOpen(false)} className="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-100">Katalog UMKM</PublicLink>
                        <div className="pt-3 border-t border-slate-200">
                            {authenticated ? (
                                <a href={urls.dashboard} className="block px-4 py-2.5 rounded-xl text-base font-semibold text-blue-600 hover:bg-blue-50">Panel Admin</a>
                            ) : (
                                <a href={urls.login} className="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-700 hover:bg-slate-100">Login Pengelola</a>
                            )}
                        </div>
                    </div>
                </div>
            </header>
    );
}
