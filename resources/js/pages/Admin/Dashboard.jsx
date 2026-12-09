import AdminLayout from '../../layouts/AdminLayout';
import useAdminLayout from '../../hooks/useAdminLayout';

export default function Dashboard({ totalUmkm, publishedCount, draftCount, withCoordsCount, scaleCounts, categories, latestUmkms, latestClusterCount }) {
    const { links } = useAdminLayout();

    return (
        <div className="space-y-6">
            {/* Stat Counters Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {/* Stat 1 */}
                <div className="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p className="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total UMKM</p>
                        <p className="text-3xl font-extrabold text-slate-900 mt-1">{totalUmkm}</p>
                        <p className="text-xs text-slate-500 mt-1 flex items-center gap-1">
                            <span className="text-emerald-600 font-semibold">Tercatat</span> dalam basis data
                        </p>
                    </div>
                    <div className="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>

                {/* Stat 2 */}
                <div className="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p className="text-xs font-semibold text-slate-500 uppercase tracking-wider">Publikasi Aktif</p>
                        <p className="text-3xl font-extrabold text-emerald-600 mt-1">{publishedCount}</p>
                        <p className="text-xs text-slate-500 mt-1">Tayang di peta & katalog</p>
                    </div>
                    <div className="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                {/* Stat 3 */}
                <div className="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p className="text-xs font-semibold text-slate-500 uppercase tracking-wider">Titik Koordinat</p>
                        <p className="text-3xl font-extrabold text-sky-600 mt-1">{withCoordsCount}</p>
                        <p className="text-xs text-slate-500 mt-1">Memiliki koordinat GPS</p>
                    </div>
                    <div className="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>

                {/* Stat 4 */}
                <div className="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p className="text-xs font-semibold text-slate-500 uppercase tracking-wider">Perlu Dilengkapi</p>
                        <p className="text-3xl font-extrabold text-amber-600 mt-1">{draftCount + (totalUmkm - withCoordsCount)}</p>
                        <p className="text-xs text-slate-500 mt-1">Draf atau tanpa titik peta</p>
                    </div>
                    <div className="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </div>
            </div>

            {/* 2 Column Section: Skala Usaha & Kategori */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Card 1: Distribusi Skala Usaha */}
                <div className="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h2 className="text-base font-bold text-slate-900 mb-4">Distribusi Skala Usaha</h2>
                    <div className="space-y-4">
                        <div>
                            <div className="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                <span>Usaha Mikro</span>
                                <span className="text-slate-900">{scaleCounts.mikro} Unit</span>
                            </div>
                            <div className="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div className="bg-emerald-500 h-2.5 rounded-full" style={{ width: `${totalUmkm > 0 ? (scaleCounts.mikro / totalUmkm) * 100 : 0}%` }}></div>
                            </div>
                        </div>

                        <div>
                            <div className="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                <span>Usaha Kecil</span>
                                <span className="text-slate-900">{scaleCounts.kecil} Unit</span>
                            </div>
                            <div className="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div className="bg-teal-500 h-2.5 rounded-full" style={{ width: `${totalUmkm > 0 ? (scaleCounts.kecil / totalUmkm) * 100 : 0}%` }}></div>
                            </div>
                        </div>

                        <div>
                            <div className="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                                <span>Usaha Menengah</span>
                                <span className="text-slate-900">{scaleCounts.menengah} Unit</span>
                            </div>
                            <div className="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div className="bg-indigo-500 h-2.5 rounded-full" style={{ width: `${totalUmkm > 0 ? (scaleCounts.menengah / totalUmkm) * 100 : 0}%` }}></div>
                            </div>
                        </div>
                    </div>

                    {/* Integrasi K-Modes Live Widget */}
                    <div className="mt-6 p-4 rounded-2xl bg-[#F5FAFF] border border-[#DCE7F2] text-xs">
                        <div className="flex items-center justify-between mb-2">
                            <span className="font-bold text-[#0B2A4A] flex items-center gap-1.5">
                                <span className="w-2 h-2 rounded-full bg-[#1E5AA8]"></span>
                                Clustering K-Modes Terintegrasi
                            </span>
                            {latestClusterCount !== null && (
                                <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                    {latestClusterCount} Klaster
                                </span>
                            )}
                        </div>
                        <p className="text-[#4A607A] leading-relaxed mb-3">
                            5 Atribut kategorikal (Jenis Produk, Jangkauan, Pelayanan, Legalitas, Kepemilikan) siap diproses algoritma K-Modes.
                        </p>
                        <a href={links.cluster} className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1E5AA8] hover:bg-[#0B2A4A] text-white font-semibold text-[11px] transition">
                            Buka Panel K-Modes &rarr;
                        </a>
                    </div>
                </div>

                {/* Card 2: Kategori Usaha */}
                <div className="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h2 className="text-base font-bold text-slate-900 mb-4">Sebaran Kategori Usaha di Kelurahan Dermo</h2>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {categories.map((category) => (
                            <div key={category.id} className="p-3.5 rounded-xl border border-slate-200/80 hover:border-emerald-300 hover:bg-emerald-50/30 transition flex items-center justify-between">
                                <div className="overflow-hidden">
                                    <p className="font-semibold text-sm text-slate-800 truncate">{category.name}</p>
                                    <p className="text-xs text-slate-500 truncate">{category.description ?? 'Tidak ada deskripsi'}</p>
                                </div>
                                <span className="ml-3 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                    {category.count}
                                </span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>

            {/* Recent UMKM Table */}
            <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div className="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 className="text-base font-bold text-slate-900">Data UMKM Terbaru</h2>
                        <p className="text-xs text-slate-500 mt-0.5">Daftar entri usaha yang baru ditambahkan ke sistem</p>
                    </div>
                    <a href={links.businesses} className="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                        Lihat Semua UMKM &rarr;
                    </a>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm text-slate-600">
                        <thead className="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                            <tr>
                                <th className="px-6 py-3.5">Nama Usaha</th>
                                <th className="px-6 py-3.5">Kategori</th>
                                <th className="px-6 py-3.5">Skala / Kanal</th>
                                <th className="px-6 py-3.5">Status Titik</th>
                                <th className="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {latestUmkms.length ? latestUmkms.map((item) => (
                                <tr key={item.id} className="hover:bg-slate-50/60 transition">
                                    <td className="px-6 py-4 font-semibold text-slate-900">
                                        {item.name}
                                        <span className="block text-xs font-normal text-slate-500 truncate max-w-xs">{item.address}</span>
                                    </td>
                                    <td className="px-6 py-4">
                                        <span className="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                            {item.categoryName ?? '-'}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4 text-xs">
                                        <span className="capitalize font-semibold text-slate-700">{item.businessScale}</span>{' '}
                                        <span className="text-slate-400">•</span>{' '}
                                        <span className="capitalize text-slate-500">{item.salesChannel}</span>
                                    </td>
                                    <td className="px-6 py-4">
                                        {item.hasCoordinates ? (
                                            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span className="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Ada Koordinat
                                            </span>
                                        ) : (
                                            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                <span className="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Belum Ada Titik
                                            </span>
                                        )}
                                    </td>
                                    <td className="px-6 py-4 text-right space-x-2">
                                        <a href={item.editUrl} className="text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                            Edit
                                        </a>{' '}
                                        <a href={item.detailUrl} className="text-xs font-semibold text-slate-600 hover:text-slate-900">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan="5" className="px-6 py-8 text-center text-slate-400 text-sm">
                                        Belum ada data UMKM yang tersimpan.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}

Dashboard.layout = (page) => <AdminLayout>{page}</AdminLayout>;
