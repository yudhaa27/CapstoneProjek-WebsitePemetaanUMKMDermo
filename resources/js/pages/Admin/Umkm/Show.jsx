import { useRef } from 'react';
import AdminLink from '../../../components/admin/AdminLink';
import AdminLayout from '../../../layouts/AdminLayout';
import useAdminLeaflet from '../../../hooks/useAdminLeaflet';

export default function Show({ business }) {
    const mapRef = useRef(null);
    useAdminLeaflet(mapRef, {
        latitude: business.location?.[0], longitude: business.location?.[1], zoom: 16,
        name: business.name, address: business.address,
    });

    return (
        <AdminLayout>
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

                    <div className="p-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span className="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-2">
                                {business.category ?? 'Tanpa Kategori'}
                            </span>
                            <h2 className="text-xl sm:text-2xl font-bold tracking-tight">{business.name}</h2>
                            <p className="text-xs text-slate-400 mt-1">ID Sistem: #{business.id} • Ditambahkan: {business.createdAt}</p>
                        </div>

                        <div className="flex items-center gap-2">
                            <AdminLink href={business.editUrl} className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit Data
                            </AdminLink>
                            <a href={business.publicUrl} target="_blank" className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition">
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Halaman Publik
                            </a>
                        </div>
                    </div>

                    <div className="p-6 sm:p-8 space-y-6">

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <div className="md:col-span-1">
                                {business.photoUrl ? (
                                    <img src={business.photoUrl} alt={business.name} className="w-full h-56 object-cover rounded-2xl border border-slate-200 shadow-sm" />
                                ) : (
                                    <div className="w-full h-56 rounded-2xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400">
                                        <svg className="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span className="text-xs">Foto belum diunggah</span>
                                    </div>
                                )}
                            </div>

                            <div className="md:col-span-2 space-y-4">
                                <div>
                                    <h3 className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Deskripsi Usaha</h3>
                                    <p className="text-sm text-slate-700 mt-1 leading-relaxed">{business.description ?? 'Belum ada deskripsi yang ditambahkan.'}</p>
                                </div>

                                <div>
                                    <h3 className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Alamat Usaha</h3>
                                    <p className="text-sm text-slate-800 font-medium mt-1">{business.address}</p>
                                </div>

                                <div className="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2">
                                    <div className="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span className="text-[11px] font-semibold text-slate-400 uppercase block">Skala Usaha</span>
                                        <span className="text-sm font-bold text-slate-800 capitalize">{business.scale}</span>
                                    </div>

                                    <div className="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span className="text-[11px] font-semibold text-slate-400 uppercase block">Metode Penjualan</span>
                                        <span className="text-sm font-bold text-slate-800 capitalize">{business.salesChannel}</span>
                                    </div>

                                    <div className="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span className="text-[11px] font-semibold text-slate-400 uppercase block">Kontak / Telepon</span>
                                        <span className="text-sm font-bold text-slate-800">{business.phone ?? '-'}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="p-6 rounded-2xl bg-[#F5FAFF] border border-[#DCE7F2] shadow-sm space-y-4">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#DCE7F2] pb-3">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-8 h-8 rounded-xl bg-[#1E5AA8] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                        <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                                    </div>
                                    <div>
                                        <h3 className="text-sm font-bold text-[#0B2A4A]">Atribut Clustering K-Modes (Kategori Baku)</h3>
                                        <p className="text-xs text-[#4A607A]">5 Variabel kategorikal yang digunakan dalam segmentasi machine learning K-Modes</p>
                                    </div>
                                </div>

                                {business.cluster ? (
                                    <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-[#1E5AA8] text-white shadow-sm">
                                        <span className="w-2 h-2 rounded-full bg-[#4FA3E0] animate-pulse"></span>
                                        {business.cluster}
                                    </span>
                                ) : (
                                    <span className="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Belum Terklaster
                                    </span>
                                )}
                            </div>

                            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-1">

                                <div className="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                                    <span className="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">1. Jenis Produk</span>
                                    <span className="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {business.productType ?? 'Belum diisi'}
                                    </span>
                                </div>

                                <div className="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                                    <span className="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">2. Jangkauan</span>
                                    <span className="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {business.marketReach ?? 'Belum diisi'}
                                    </span>
                                </div>

                                <div className="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                                    <span className="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">3. Pelayanan</span>
                                    <span className="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {business.serviceType ?? 'Belum diisi'}
                                    </span>
                                </div>

                                <div className="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                                    <span className="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">4. Legalitas</span>
                                    <span className={"inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold " + (business.isLegal ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-600 border border-slate-200')}>
                                        {business.legalityLabel ?? 'Belum diisi'}
                                    </span>
                                </div>

                                <div className="p-3.5 rounded-xl bg-white border border-[#DCE7F2]">
                                    <span className="text-[10px] font-bold text-[#4A607A] uppercase tracking-wider block">5. Kepemilikan</span>
                                    <span className="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                                        {business.ownershipLabel ?? 'Belum diisi'}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {business.location && (
                            <div className="border-t border-slate-100 pt-6">
                                <h3 className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                                    Titik Koordinat Geografis ({business.location[0]}, {business.location[1]})
                                </h3>
                                <div id="detail-map" ref={mapRef} className="w-full h-64 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
