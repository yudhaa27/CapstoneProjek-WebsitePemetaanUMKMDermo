import AdminLink from './AdminLink';

const linkStyle = 'flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium transition ';

export default function AdminSidebar({ links, user, logoUrl, csrfToken, section = 'dashboard' }) {
    const navClass = key => linkStyle + (key === section
        ? 'bg-emerald-600 text-white font-semibold'
        : 'text-slate-300 hover:bg-slate-800 hover:text-white');

    return (
        <aside className="w-full md:w-64 bg-slate-900 text-slate-200 flex-shrink-0 flex flex-col justify-between border-r border-slate-800">
            <div>
                {/* Header Brand */}
                <div className="h-16 px-6 flex items-center justify-between border-b border-slate-800">
                    <AdminLink section="dashboard" href={links.dashboard} className="flex items-center gap-2.5">
                        <img src={logoUrl} alt="" width="500" height="500" className="size-10 shrink-0 object-contain" />
                        <div>
                            <span className="font-bold text-white tracking-tight text-sm block">Admin SIG Dermo</span>
                            <span className="text-[11px] text-emerald-400 block font-medium">Kelurahan Dermo</span>
                        </div>
                    </AdminLink>
                </div>

                {/* Navigation Links */}
                <nav className="p-4 space-y-1.5 text-sm">
                    <div className="px-3 py-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Menu Utama
                    </div>
                    <AdminLink section="dashboard" href={links.dashboard} className={navClass("dashboard")}>
                        <svg className="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </AdminLink>

                    <AdminLink section="businesses" href={links.businesses} className={navClass("businesses")}>
                        <svg className="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Manajemen UMKM
                    </AdminLink>

                    <AdminLink section="cluster" href={links.cluster} className={navClass("cluster")}>
                        <svg className="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        Clustering K-Modes
                    </AdminLink>

                    <div className="pt-4 px-3 py-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Sistem & Akses Cepat
                    </div>
                    <a href={links.map} target="_blank" className="flex items-center justify-between px-3.5 py-2.5 rounded-lg font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        <span className="flex items-center gap-3">
                            <svg className="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Lihat Peta Publik
                        </span>
                        <svg className="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href={links.home} target="_blank" className="flex items-center justify-between px-3.5 py-2.5 rounded-lg font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        <span className="flex items-center gap-3">
                            <svg className="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            Lihat Web Publik
                        </span>
                        <svg className="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </nav>
            </div>

            {/* Sidebar User Footer */}
            <div className="p-4 border-t border-slate-800 bg-slate-950/40">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-3 overflow-hidden">
                        <div className="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center font-bold text-white text-xs">
                            {user.initial}
                        </div>
                        <div className="overflow-hidden">
                            <p className="text-xs font-semibold text-white truncate">{user.name}</p>
                            <p className="text-[11px] text-slate-400 truncate">{user.email}</p>
                        </div>
                    </div>

                    <form method="POST" action={links.logout}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <button type="submit" className="p-2 text-slate-400 hover:text-red-400 hover:bg-slate-800 rounded-lg transition" title="Logout">
                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    );
}
