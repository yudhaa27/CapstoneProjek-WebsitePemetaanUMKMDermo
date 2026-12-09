import { Link } from '@inertiajs/react';

const navLinkStyle = 'inline-flex min-h-9 items-center rounded text-sm font-medium text-slate-300 hover:text-white hover:underline underline-offset-4 active:text-blue-200 motion-safe:transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300';

export default function PublicFooter({ urls, logo, year }) {
    return (
        <footer className="mt-20 border-t border-slate-800 bg-slate-950 text-slate-300">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-6 sm:pt-12">
                <div className="grid grid-cols-2 gap-x-5 gap-y-7 sm:gap-x-8 lg:grid-cols-4">
                    <div className="col-span-2 space-y-3">
                        <div className="flex items-center gap-3">
                            <img src={logo} alt="" width="500" height="500" className="size-11 shrink-0 object-contain" />
                            <div>
                                <p className="text-xl font-extrabold tracking-tight leading-tight text-white">DERMORA</p>
                                <p className="text-xs font-semibold leading-snug text-blue-200">Dermo Mapping & Business Area</p>
                            </div>
                        </div>
                        <p className="max-w-md text-sm leading-relaxed">
                            Platform pemetaan dan informasi UMKM Kelurahan Dermo yang membantu masyarakat mengenal usaha lokal, menemukan lokasi usaha, dan menjelajahi potensi ekonomi wilayah.
                        </p>
                        <p className="max-w-md text-sm leading-relaxed text-slate-400">
                            Dikembangkan sebagai Capstone Project Program Studi Sistem Informasi, Universitas Nusantara PGRI Kediri.
                        </p>
                    </div>

                    <nav aria-label="Navigasi footer">
                        <h2 className="mb-1 text-sm font-semibold text-white">Navigasi</h2>
                        <ul>
                            <li><Link href={urls.home} className={navLinkStyle}>Beranda</Link></li>
                            <li><Link href={urls.map} className={navLinkStyle}>Peta UMKM</Link></li>
                            <li><Link href={urls.catalog} className={navLinkStyle}>Katalog UMKM</Link></li>
                            <li><a href={urls.login} className={navLinkStyle}>Masuk Pengelola</a></li>
                        </ul>
                    </nav>

                    <div>
                        <h2 className="mb-2 text-sm font-semibold text-white">Wilayah</h2>
                        <p className="text-sm leading-relaxed">
                            Kelurahan Dermo, Kecamatan Mojoroto, Kota Kediri, Jawa Timur.
                        </p>
                    </div>
                </div>

                <div className="mt-7 border-t border-slate-700 pt-5">
                    <p className="text-xs leading-relaxed text-slate-400">
                        &copy; {year} DERMORA · Sistem Informasi Pemetaan UMKM Kelurahan Dermo. Seluruh hak cipta dilindungi.
                    </p>
                </div>
            </div>
        </footer>
    );
}
