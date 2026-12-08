import { useForm } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import AdminLayout from '../../../layouts/AdminLayout';
import AdminLink from '../../../components/admin/AdminLink';
import useAdminLayout from '../../../hooks/useAdminLayout';
import UmkmCoordinates from '../../../components/admin/UmkmCoordinates';
import useGuardedSubmission from '../../../hooks/useGuardedSubmission';

export default function Form({ editing, values, photoUrl, cluster, categories, options, submitUrl, resolveUrl }) {
    const { links } = useAdminLayout();
    const initial = useRef(values).current;
    const form = useForm({ ...values, photo: null, _method: editing ? 'PUT' : 'POST' });
    const submit = useGuardedSubmission();
    const [preview, setPreview] = useState(null);
    const file = form.data.photo;

    useEffect(() => {
        if (!file || !file.type.startsWith('image/')) {
            setPreview(null);
            return;
        }
        const url = URL.createObjectURL(file);
        setPreview(url);
        return () => URL.revokeObjectURL(url);
    }, [file]);

    const field = key => ({ value: form.data[key], onChange: event => form.setData(key, event.target.value) });
    function handleSubmit(event) {
        event.preventDefault();
        submit(form.post, submitUrl, { forceFormData: true });
    }

    return (
        <AdminLayout>
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div className="border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                        <div>
                            <h2 className="text-base font-bold text-slate-900">{editing ? 'Perbarui Profil UMKM' : 'Identitas & Informasi Usaha'}</h2>
                            <p className="text-xs text-slate-500">{editing ? 'Ubah data profil, status publikasi, atau perbarui titik koordinat lokasi' : 'Lengkapi formulir profil UMKM untuk pencatatan dan pemetaan wilayah Kelurahan Dermo'}</p>
                        </div>
                        <AdminLink href={links.businesses} className="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                            &larr; Kembali ke Daftar
                        </AdminLink>
                    </div>

                    <form action={submitUrl} onSubmit={handleSubmit} method="POST" encType="multipart/form-data" className="space-y-6">


                        <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label htmlFor="name" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nama Usaha / Merk <span className="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" {...field('name')} required
                                    placeholder={editing ? undefined : "Contoh: Tahu Kuning Dermo Barokah"}
                                    className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" />
                            </div>

                            <div>
                                <label htmlFor="category_id" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Kategori Usaha <span className="text-red-500">*</span>
                                </label>
                                <select name="category_id" id="category_id" {...field('category_id')} required
                                    className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                                    {!editing && <option value="">-- Pilih Kategori --</option>}
                                    {categories.map(category => <option key={category.id} value={category.id}>{category.name}</option>)}
                                </select>
                            </div>
                        </div>

                        <div>
                            <label htmlFor="description" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                {editing ? 'Deskripsi Usaha' : 'Deskripsi Produk / Usaha'}
                            </label>
                            <textarea name="description" id="description" rows="3"
                                placeholder={editing ? undefined : "Jelaskan produk unggulan, keunikan, jam buka, atau profil singkat usaha..."}
                                className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" {...field('description')} />
                        </div>

                        <div>
                            <label htmlFor="address" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alamat Lengkap <span className="text-red-500">*</span>
                            </label>
                            <textarea name="address" id="address" rows="2" required
                                placeholder={editing ? undefined : "Contoh: Jl. Dermo Permai RT 03 / RW 01, Kelurahan Dermo, Kec. Mojoroto..."}
                                className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" {...field('address')} />
                        </div>

                        <div className="p-6 rounded-2xl bg-[#F5FAFF] border border-[#DCE7F2] shadow-sm space-y-5">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#DCE7F2] pb-3">
                                <div>
                                    <div className="flex items-center gap-2">
                                        <span className="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#1E5AA8] text-white text-xs font-bold">5</span>
                                        <h3 className="text-sm font-bold text-[#0B2A4A] tracking-tight">
                                            Atribut Kategorikal Clustering K-Modes
                                        </h3>
                                    </div>
                                    <p className="text-xs text-[#4A607A] mt-0.5">
                                        {editing ? 'Pilihan baku bertipe kategorikal untuk analisis klaster K-Modes. Dropdown menjamin konsistensi kategori di database.' : 'Pilihan baku bertipe kategorikal sebagai variabel masukan algoritma K-Modes. Pilihan dropdown menjamin konsistensi data tanpa salah eja.'}
                                    </p>
                                </div>
                                {!editing && <span className="self-start sm:self-auto inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">
                                    Wajib untuk Clustering
                                </span>}
                                {editing && (cluster ? (
                                    <span className="self-start sm:self-auto inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#EAF3FB] text-[#1E5AA8] border border-[#DCE7F2]">Klaster Saat Ini: {cluster}</span>
                                ) : (
                                    <span className="self-start sm:self-auto inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Belum Terklaster</span>
                                ))}
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                                <div>
                                    <label htmlFor="product_type" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        1. Jenis Produk <span className="text-red-500">*</span>
                                    </label>
                                    <select name="product_type" id="product_type" {...field('product_type')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="">-- Pilih Jenis Produk --</option>
                                        {Object.entries(options.product_type).map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Contoh: Makanan, Kerajinan, Pakaian/Batik</span>
                                </div>

                                <div>
                                    <label htmlFor="market_reach" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        2. Jangkauan Pemasaran <span className="text-red-500">*</span>
                                    </label>
                                    <select name="market_reach" id="market_reach" {...field('market_reach')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="">-- Pilih Jangkauan Pemasaran --</option>
                                        {Object.entries(options.market_reach).map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Cakupan distribusi produk/jasa</span>
                                </div>

                                <div>
                                    <label htmlFor="service_type" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        3. Jenis Pelayanan <span className="text-red-500">*</span>
                                    </label>
                                    <select name="service_type" id="service_type" {...field('service_type')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="">-- Pilih Jenis Pelayanan --</option>
                                        {Object.entries(options.service_type).map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Layanan offline, online, atau keduanya</span>
                                </div>

                                <div>
                                    <label htmlFor="business_legality" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        4. Legalitas Usaha <span className="text-red-500">*</span>
                                    </label>
                                    <select name="business_legality" id="business_legality" {...field('business_legality')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="">-- Pilih Status Legalitas --</option>
                                        {Object.entries(options.business_legality).map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Kepemilikan izin resmi (NIB/PIRT/Halal)</span>
                                </div>

                                <div>
                                    <label htmlFor="ownership_status" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        5. Status Kepemilikan <span className="text-red-500">*</span>
                                    </label>
                                    <select name="ownership_status" id="ownership_status" {...field('ownership_status')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="">-- Pilih Status Kepemilikan --</option>
                                        {Object.entries(options.ownership_status).map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Status tempat operasional usaha</span>
                                </div>

                                <div>
                                    <label htmlFor="business_scale" className="block text-xs font-semibold text-[#0B2A4A] uppercase tracking-wider mb-1.5">
                                        Skala Usaha <span className="text-red-500">*</span>
                                    </label>
                                    <select name="business_scale" id="business_scale" {...field('business_scale')} required
                                        className="w-full h-12 px-4 rounded-xl bg-white border border-[#DCE7F2] text-sm text-slate-800 focus:outline-none focus:border-[#1E5AA8] focus:ring-4 focus:ring-[#4FA3E0]/25 transition">
                                        <option value="mikro">Usaha Mikro</option>
                                        <option value="kecil">Usaha Kecil</option>
                                        <option value="menengah">Usaha Menengah</option>
                                    </select>
                                    <span className="text-[11px] text-[#4A607A] mt-1 block">Estimasi modal kerja & omzet</span>
                                </div>
                            </div>

                            <input type="hidden" name="sales_channel" id="sales_channel" value={form.data.sales_channel} />
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label htmlFor="public_phone" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    No. Telepon / WhatsApp
                                </label>
                                <input type="text" name="public_phone" id="public_phone" {...field('public_phone')}
                                    placeholder={editing ? undefined : "Contoh: 081234567890"}
                                    className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition" />
                            </div>

                            <div>
                                <label htmlFor="status" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Status Publikasi <span className="text-red-500">*</span>
                                </label>
                                <select name="status" id="status" {...field('status')} required
                                    className="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition">
                                    <option value="published">{editing ? 'Terpublikasi' : 'Langsung Publikasikan'}</option>
                                    <option value="draft">{editing ? 'Draf' : 'Simpan Sebagai Draf'}</option>
                                    <option value="archived">Arsip</option>
                                </select>
                            </div>

                            <div>
                                <label htmlFor="photo" className="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    {editing ? 'Ganti Foto Usaha (Opsional)' : 'Foto Usaha / Produk (Maks 3MB)'}
                                </label>
                                <input type="file" name="photo" id="photo" onChange={event => form.setData('photo', event.target.files[0] ?? null)} accept="image/jpeg,image/png,image/webp"
                                    className="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" />
                                {(preview || photoUrl) && (
                                    <div className="mt-2 flex items-center gap-2">
                                        <img src={preview || photoUrl} alt={form.data.name} className="w-10 h-10 object-cover rounded-lg border" />
                                        <span className="text-[11px] text-slate-500">{preview ? 'Pratinjau foto' : 'Foto saat ini'}</span>
                                    </div>
                                )}
                            </div>
                        </div>

                        <UmkmCoordinates editing={editing} field={field} initial={initial} setData={form.setData} resolveUrl={resolveUrl} />

                        <div className="border-t border-slate-100 pt-6 flex items-center justify-end gap-3">
                            <AdminLink href={links.businesses} className="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                                Batal
                            </AdminLink>
                            <button type="submit" disabled={form.processing} className="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-md shadow-emerald-500/20 transition">
                                {editing ? 'Simpan Perubahan' : 'Simpan Data UMKM'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AdminLayout>
    );
}
