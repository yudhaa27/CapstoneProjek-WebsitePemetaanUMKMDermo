import { Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-300';
const linkStyle = 'flex min-h-11 items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold motion-safe:transition-colors ' + focus;
const icons = {
    dashboard: 'M3 12l9-9 9 9m-2-2v10h-5v-6h-4v6H5V10',
    businesses: 'M3 21h18M6 21V5h12v16M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4',
    cluster: 'M9 3h6v6H9zM3 15h6v6H3zM15 15h6v6h-6zM12 9v3m-6 3v-3h12v3',
    map: 'M9 20l-6 2V6l6-2 6 2 6-2v16l-6 2-6-2zm0 0V4m6 2v16',
    home: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20Z',
    external: 'M13 5h6v6m0-6-9 9m5-7H5v12h12v-8',
    logout: 'M11 7V4H5v16h6v-3m1-5h9m-3-3 3 3-3 3',
    menu: 'M4 6h16M4 12h16M4 18h16',
    close: 'm6 6 12 12M18 6 6 18',
};

function Icon({ name, small = false }) {
    return (
        <svg aria-hidden="true" className={small ? 'size-4 shrink-0' : 'size-5 shrink-0'} fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" d={icons[name]} />
        </svg>
    );
}

export default function AdminSidebar({ links, user, logoUrl, csrfToken, section = 'dashboard' }) {
    const [open, setOpen] = useState(false);
    const menuButton = useRef(null);
    useEffect(() => router.on('navigate', () => setOpen(false)), []);

    function closeMenu() {
        if (!open) return;
        setOpen(false);
        menuButton.current?.focus({ preventScroll: true });
    }

    function handleEscape(event) {
        if (open && event.key === 'Escape') {
            event.preventDefault();
            closeMenu();
        }
    }

    return (
        <aside onKeyDown={handleEscape} className="w-full min-w-0 shrink-0 border-slate-800 bg-[#0B2A4A] text-slate-200 lg:sticky lg:top-0 lg:flex lg:h-dvh lg:w-64 lg:flex-col lg:self-start lg:overflow-y-auto lg:border-r">
            <div className="flex min-h-16 items-center justify-between gap-2 border-b border-white/15 px-4 lg:px-5">
                <Link href={links.dashboard} onClick={closeMenu} className={'inline-flex min-h-11 min-w-0 items-center gap-2.5 rounded-lg ' + focus}>
                    <img src={logoUrl} alt="" width="500" height="500" className="size-9 shrink-0 object-contain" />
                    <span className="min-w-0">
                        <span className="block wrap-anywhere text-sm font-bold text-white">DERMORA Pengelola</span>
                        <span className="block text-xs text-sky-200">Kelurahan Dermo</span>
                    </span>
                </Link>
                <button ref={menuButton} type="button" aria-expanded={open} aria-controls="admin-navigation"
                    onClick={() => setOpen(value => !value)} className={'inline-flex min-h-11 min-w-11 shrink-0 items-center justify-center gap-1.5 rounded-lg px-2.5 text-sm font-semibold text-white hover:bg-white/10 motion-safe:transition-colors lg:hidden ' + focus}>
                    <Icon name={open ? 'close' : 'menu'} /> {open ? 'Tutup menu' : 'Menu'}
                </button>
            </div>

            <div id="admin-navigation" className={(open ? 'flex' : 'hidden') + ' min-w-0 flex-1 flex-col justify-between lg:flex'}>
                <nav aria-label="Navigasi pengelola" className="space-y-1 p-3.5">
                    <p className="px-3 py-2 text-xs font-semibold text-sky-200">Pengelolaan</p>
                    {[
                        ['dashboard', 'Ringkasan UMKM'],
                        ['businesses', 'Manajemen UMKM'],
                        ['cluster', 'Clustering K-Modes'],
                    ].map(([key, label]) => (
                        <Link key={key} href={links[key]} aria-current={section === key ? 'page' : undefined} onClick={closeMenu}
                            className={linkStyle + (section === key ? 'bg-[#1E5AA8] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white')}>
                            <Icon name={key} /> <span>{label}</span>
                        </Link>
                    ))}

                    <p className="px-3 pt-4 pb-1.5 text-xs font-semibold text-sky-200">Website publik</p>
                    {[
                        ['map', 'Buka Peta UMKM'],
                        ['home', 'Buka website publik'],
                    ].map(([key, label]) => (
                        <a key={key} href={links[key]} target="_blank" rel="noopener noreferrer" onClick={closeMenu}
                            className={linkStyle + ' text-slate-200 hover:bg-white/10 hover:text-white'}>
                            <Icon name={key} />
                            <span className="min-w-0 flex-1">{label}<span className="sr-only"> (tab baru)</span></span>
                            <Icon name="external" small />
                        </a>
                    ))}
                </nav>

                <div className="flex min-w-0 flex-wrap items-center justify-between gap-2 border-t border-white/15 p-3.5">
                    <div className="flex min-w-0 flex-1 basis-32 items-center gap-2.5">
                        <span aria-hidden="true" className="grid size-9 shrink-0 place-items-center rounded-full bg-white/15 text-xs font-bold text-white">{user.initial}</span>
                        <div className="min-w-0 wrap-anywhere">
                            <p className="text-xs font-semibold text-white">{user.name}</p>
                            <p className="text-xs text-slate-300">{user.email}</p>
                        </div>
                    </div>
                    <form method="POST" action={links.logout}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <button type="submit" className={'inline-flex min-h-11 min-w-11 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-white hover:bg-white/10 motion-safe:transition-colors ' + focus}>
                            <Icon name="logout" small /> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    );
}
