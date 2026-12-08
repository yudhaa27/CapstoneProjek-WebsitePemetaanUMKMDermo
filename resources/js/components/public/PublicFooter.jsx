import PublicLink from './PublicLink';
export default function PublicFooter({ urls, logo, year }) {
    return (
        <footer className="bg-slate-950 text-slate-300 border-t border-slate-800 mt-20">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div className="grid grid-cols-1 md:grid-cols-4 gap-10">

                        <div className="md:col-span-2 space-y-4">
                            <div className="flex items-center gap-3">
                                <img src={logo} alt="" width="500" height="500" className="size-12 shrink-0 object-contain" />
                                <span className="text-xl font-bold text-white tracking-tight">SIG Pemetaan UMKM Dermo</span>
                            </div>
                            <p className="text-sm text-slate-400 max-w-md leading-relaxed">
                                Sistem informasi geografis untuk mendokumentasikan, memetakan persebaran lokasi, serta mendukung analisis pengelompokan UMKM di Kelurahan Dermo, Kecamatan Mojoroto, Kota Kediri.
                            </p>
                            <p className="text-xs text-slate-500">
                                Proyek Capstone • Laravel 12 + PostgreSQL + Leaflet + Python K-Modes
                            </p>
                        </div>

                        <div>
                            <h3 className="text-sm font-semibold text-white tracking-wider uppercase mb-4">Navigasi</h3>
                            <ul className="space-y-2.5 text-sm text-slate-400">
                                <li><PublicLink group="home" href={urls.home} className="hover:text-white transition">Beranda Utama</PublicLink></li>
                                <li><PublicLink group="map" href={urls.map} className="hover:text-white transition">Peta Interaktif</PublicLink></li>
                                <li><PublicLink group="catalog" href={urls.catalog} className="hover:text-white transition">Katalog UMKM</PublicLink></li>
                                <li><a href={urls.login} className="hover:text-white transition">Login Pengelola</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 className="text-sm font-semibold text-white tracking-wider uppercase mb-4">Wilayah Kerja</h3>
                            <p className="text-sm text-slate-400 leading-relaxed">
                                Kantor Kelurahan Dermo<br />
                                Kecamatan Mojoroto<br />
                                Kota Kediri, Jawa Timur<br />
                                Indonesia
                            </p>
                        </div>
                    </div>

                    <div className="border-t border-slate-800/80 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
                        <p>&copy; {year} Sistem Informasi Pemetaan UMKM Kelurahan Dermo. Seluruh hak cipta dilindungi.</p>
                        <p className="mt-2 sm:mt-0">Dibuat untuk kebutuhan pemetaan & pemberdayaan ekonomi lokal.</p>
                    </div>
                </div>
            </footer>
    );
}
