import { useForm } from '@inertiajs/react';
import AdminLayout from '../../../layouts/AdminLayout';
import AdminLink from '../../../components/admin/AdminLink';
import useGuardedSubmission from '../../../hooks/useGuardedSubmission';

export default function Index({ runs, latestRun, readyCount, totalCount, runUrl }) {
    const form = useForm({ k: '3' });
    const submit = useGuardedSubmission();
    function handleSubmit(event) {
        event.preventDefault();
        submit(form.post, runUrl, { preserveState: 'errors' });
    }

    return (
        <AdminLayout>
            <div className="space-y-6 max-w-7xl mx-auto">

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <div className="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
                        <div>
                            <span className="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Total UMKM</span>
                            <span className="text-2xl font-extrabold text-[#0B2A4A] mt-1 block">{totalCount}</span>
                            <span className="text-[11px] text-[#4A607A]">Basis data Kelurahan Dermo</span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>

                    <div className="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
                        <div>
                            <span className="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Atribut Lengkap</span>
                            <span className="text-2xl font-extrabold text-emerald-600 mt-1 block">{readyCount}</span>
                            <span className="text-[11px] text-emerald-700">5 atribut terisi penuh (100%)</span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>

                    <div className="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
                        <div>
                            <span className="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Klaster Terbentuk</span>
                            <span className="text-2xl font-extrabold text-[#1E5AA8] mt-1 block">
                                {latestRun ? latestRun.clusterCount + ' Klaster' : 'Belum Ada'}
                            </span>
                            <span className="text-[11px] text-[#4A607A]">
                                {latestRun ? 'k = ' + latestRun.clusterCount : 'Jalankan algoritma'}
                            </span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-[#EAF3FB] text-[#1E5AA8] flex items-center justify-center font-bold">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                    </div>

                    <div className="p-5 rounded-2xl bg-white border border-[#DCE7F2] shadow-sm flex items-center justify-between">
                        <div>
                            <span className="text-xs font-semibold text-[#4A607A] uppercase tracking-wider block">Nilai Cost (Jarak)</span>
                            <span className="text-2xl font-extrabold text-[#0B2A4A] mt-1 block">
                                {latestRun?.cost ?? '-'}
                            </span>
                            <span className="text-[11px] text-[#4A607A]">Dissimilarity Matching Mode</span>
                        </div>
                        <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                            <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                    </div>
                </div>

                <div className="bg-white p-6 sm:p-8 rounded-2xl border border-[#DCE7F2] shadow-sm">
                    <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div className="max-w-2xl">
                            <div className="flex items-center gap-2 mb-2">
                                <span className="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                    Machine Learning K-Modes
                                </span>
                                <span className="text-xs text-[#4A607A]">Kategorikal Murni</span>
                            </div>
                            <h2 className="text-xl font-bold text-[#0B2A4A]">Pusat Pengelompokan Usaha Kelurahan Dermo</h2>
                            <p className="text-sm text-[#4A607A] mt-1.5 leading-relaxed">
                                Algoritma K-Modes memproses kelima atribut kategorikal (<strong>Jenis Produk, Jangkauan Pemasaran, Jenis Pelayanan, Legalitas Usaha, dan Status Kepemilikan</strong>) menggunakan pencocokan ketidaksamaan frekuensi modus, menghasilkan segmentasi profil UMKM tanpa merusak skala kategori.
                            </p>
                        </div>

                        <form action={runUrl} onSubmit={handleSubmit} method="POST" className="flex flex-col sm:flex-row items-center gap-3">

                            <div className="w-full sm:w-auto">
                                <label htmlFor="k" className="block text-[11px] font-semibold text-[#4A607A] uppercase mb-1">Jumlah Klaster (k):</label>
                                <select name="k" id="k" value={form.data.k} onChange={event => form.setData('k', event.target.value)} className="w-full sm:w-36 h-12 px-3 rounded-xl bg-slate-50 border border-[#DCE7F2] text-sm font-semibold text-[#0B2A4A] focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                    <option value="2">2 Klaster</option>
                                    <option value="3">3 Klaster</option>
                                    <option value="4">4 Klaster</option>
                                    <option value="5">5 Klaster</option>
                                </select>
                            </div>

                            <div className="w-full sm:w-auto self-end">
                                <button type="submit" disabled={form.processing} aria-busy={form.processing} className="w-full sm:w-auto h-12 px-6 rounded-full bg-gradient-to-r from-[#1E5AA8] to-[#4FA3E0] hover:shadow-lg hover:shadow-blue-500/25 text-white text-sm font-bold flex items-center justify-center gap-2 transition-all transform hover:-translate-y-0.5">
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {form.processing ? 'Memproses…' : 'Jalankan Clustering'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {latestRun?.assignments.length > 0 && (
                    <div className="bg-white rounded-2xl border border-[#DCE7F2] shadow-sm overflow-hidden">
                        <div className="p-6 border-b border-[#DCE7F2] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#F5FAFF]">
                            <div>
                                <h3 className="text-base font-bold text-[#0B2A4A]">Hasil Segmentasi Klaster Terkini (Run #{latestRun.id})</h3>
                                <p className="text-xs text-[#4A607A] mt-0.5">
                                    Dieksekusi pada: {latestRun.completedAt ?? '-'} • Algoritma: {latestRun.algorithm} (Versi {latestRun.version})
                                </p>
                            </div>
                            <div className="flex items-center gap-2">
                                <span className="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    Status: Selesai
                                </span>
                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-[#1E5AA8] text-white">
                                    {latestRun.assignments.length} UMKM Terklaster
                                </span>
                            </div>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm text-slate-600">
                                <thead className="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                                    <tr>
                                        <th className="px-6 py-4">UMKM</th>
                                        <th className="px-4 py-4">Jenis Produk</th>
                                        <th className="px-4 py-4">Jangkauan</th>
                                        <th className="px-4 py-4">Pelayanan</th>
                                        <th className="px-4 py-4">Legalitas</th>
                                        <th className="px-4 py-4">Kepemilikan</th>
                                        <th className="px-6 py-4 text-right">Klaster K-Modes</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {latestRun.assignments.map(item => (

                                        <tr key={item.id} className="hover:bg-slate-50/70 transition">
                                            <td className="px-6 py-4">
                                                <div className="font-bold text-slate-900">
                                                    <AdminLink href={item.businessUrl} className="hover:text-[#1E5AA8]">
                                                        {item.name}
                                                    </AdminLink>
                                                </div>
                                                <div className="text-xs text-slate-400 truncate max-w-xs">{item.address}</div>
                                            </td>
                                            <td className="px-4 py-4">
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                    {item.productType ?? '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-4">
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    {item.marketReach ?? '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-4">
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    {item.serviceType ?? '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-4">
                                                <span className={"px-2.5 py-0.5 rounded-full text-xs font-semibold " + (item.isLegal ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-600 border border-slate-200')}>
                                                    {item.legalityLabel ?? '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-4">
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                                    {item.ownershipLabel ?? '-'}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 text-right">
                                                <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                                    <span className="w-2 h-2 rounded-full bg-[#1E5AA8]"></span>
                                                    {item.cluster}
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                <div className="bg-white rounded-2xl border border-[#DCE7F2] shadow-sm overflow-hidden">
                    <div className="p-6 border-b border-[#DCE7F2]">
                        <h3 className="text-base font-bold text-[#0B2A4A]">Riwayat Eksekusi Clustering</h3>
                        <p className="text-xs text-[#4A607A] mt-0.5">Catatan audit riwayat penjalanan algoritma K-Modes dari database</p>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm text-slate-600">
                            <thead className="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                                <tr>
                                    <th className="px-6 py-3.5">ID & Waktu</th>
                                    <th className="px-6 py-3.5">Algoritma</th>
                                    <th className="px-6 py-3.5">Jumlah Klaster (k)</th>
                                    <th className="px-6 py-3.5">Data Diproses</th>
                                    <th className="px-6 py-3.5">Cost</th>
                                    <th className="px-6 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {runs.length ? runs.map(run => (
                                    <tr key={run.id} className="hover:bg-slate-50 transition">
                                        <td className="px-6 py-4">
                                            <span className="font-bold text-slate-800">#{run.id}</span>
                                            <span className="text-xs text-slate-400 block">{run.createdAt}</span>
                                        </td>
                                        <td className="px-6 py-4 font-mono text-xs uppercase">{run.algorithm}</td>
                                        <td className="px-6 py-4 font-bold text-slate-900">{run.clusterCount}</td>
                                        <td className="px-6 py-4">{run.dataCount} UMKM</td>
                                        <td className="px-6 py-4 font-mono text-xs">{run.cost ?? '-'}</td>
                                        <td className="px-6 py-4">
                                            {run.status === 'completed' ? (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>
                                            ) : run.status === 'running' ? (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Berjalan</span>
                                            ) : (
                                                <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">Gagal</span>
                                            )}
                                        </td>
                                    </tr>
                                )) : (
                                    <tr>
                                        <td colSpan="6" className="px-6 py-8 text-center text-slate-400">
                                            Belum ada riwayat clustering yang tersimpan.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
