import { Link, useForm } from '@inertiajs/react';
import { useRef } from 'react';
import AdminLayout from '../../../layouts/AdminLayout';
import useAdminLayout from '../../../hooks/useAdminLayout';
import UmkmCoordinates from '../../../components/admin/UmkmCoordinates';
import UmkmPhotoUploader from '../../../components/admin/UmkmPhotoUploader';
import useGuardedSubmission from '../../../hooks/useGuardedSubmission';

const control = 'w-full min-h-11 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8] aria-invalid:border-red-600';
const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const characteristics = {
    product_type: 'Jenis produk',
    market_reach: 'Jangkauan pemasaran',
    service_type: 'Jenis layanan',
    business_legality: 'Legalitas',
    ownership_status: 'Status kepemilikan',
};
const scales = { mikro: 'Usaha mikro', kecil: 'Usaha kecil', menengah: 'Usaha menengah' };
const statuses = { published: 'Terpublikasi', draft: 'Draf', archived: 'Arsip' };

function Section({ title, description, children }) {
    return (
        <section className="space-y-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div>
                <h2 className="text-base font-bold text-[#0B2A4A]">{title}</h2>
                {description && <p className="mt-1 text-sm text-slate-600">{description}</p>}
            </div>
            {children}
        </section>
    );
}

export default function Form({ editing, values, photoUrl, photos, cluster, categories, options, submitUrl, resolveUrl }) {
    const { links } = useAdminLayout();
    const initial = useRef(values).current;
    const form = useForm({
        ...values, photos: [], remove_photo_ids: [], primary_photo_id: null, primary_photo_index: null,
        _method: editing ? 'PUT' : 'POST',
    });
    const submit = useGuardedSubmission();

    function field(key) {
        return {
            id: key,
            name: key,
            value: form.data[key],
            onChange: event => form.setData(key, event.target.value),
            'aria-invalid': Boolean(form.errors[key]),
            'aria-describedby': form.errors[key] ? key + '-error' : undefined,
            className: control,
        };
    }

    function error(key) {
        return form.errors[key] && <p id={key + '-error'} className="text-sm font-medium text-red-800">{form.errors[key]}</p>;
    }

    function select(key, label, entries, showPlaceholder = true) {
        return (
            <div className="min-w-0 space-y-1.5" key={key}>
                <label htmlFor={key} className="text-sm font-semibold text-slate-800">{label}</label>
                <select {...field(key)} required>
                    {showPlaceholder && <option value="">Pilih {label.toLowerCase()}</option>}
                    {entries.map(([value, text]) => <option key={value} value={value}>{text}</option>)}
                </select>
                {error(key)}
            </div>
        );
    }

    function handleSubmit(event) {
        event.preventDefault();
        submit(form.post, submitUrl, {
            forceFormData: true,
            preserveScroll: true,
            onError: errors => {
                const first = Object.keys(errors)[0];
                const target = first && (document.getElementById(first) ?? document.getElementById('photos'));
                if (target) target.focus();
            },
        });
    }

    return (
        <AdminLayout showCreateAction={editing}>
            <form action={submitUrl} onSubmit={handleSubmit} method="POST" encType="multipart/form-data"
                className="mx-auto max-w-5xl space-y-4">
                <Section title="Informasi usaha">
                    <div className="grid gap-4 sm:grid-cols-2">
                        <div className="min-w-0 space-y-1.5">
                            <label htmlFor="name" className="text-sm font-semibold text-slate-800">Nama usaha</label>
                            <input {...field('name')} maxLength={255} required />
                            {error('name')}
                        </div>
                        {select('category_id', 'Kategori usaha', categories.map(({ id, name }) => [id, name]))}
                    </div>
                    <div className="space-y-1.5">
                        <label htmlFor="description" className="text-sm font-semibold text-slate-800">Deskripsi usaha <span className="font-normal text-slate-600">(opsional)</span></label>
                        <textarea {...field('description')} rows={3} />
                        {error('description')}
                    </div>
                </Section>

                <Section title="Karakteristik usaha" description="Lima atribut pertama digunakan untuk pengelompokan K-Modes.">
                    {editing && <p className="wrap-anywhere text-sm text-slate-700">{cluster ? 'Kelompok usaha saat ini · ' + cluster : 'Belum dikelompokkan'}</p>}
                    <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        {Object.entries(characteristics).map(([key, label]) => select(key, label, Object.entries(options[key])))}
                        {select('business_scale', 'Skala usaha', Object.entries(scales), false)}
                    </div>
                    <input type="hidden" name="sales_channel" value={form.data.sales_channel} />
                    {error('sales_channel')}
                </Section>

                <Section title="Lokasi usaha">
                    <div className="space-y-1.5">
                        <label htmlFor="address" className="text-sm font-semibold text-slate-800">Alamat lengkap</label>
                        <textarea {...field('address')} rows={2} required />
                        {error('address')}
                    </div>
                    <UmkmCoordinates field={field} error={error} current={form.data} editing={editing}
                        initial={initial} setData={form.setData} resolveUrl={resolveUrl} />
                </Section>

                <Section title="Kontak">
                    <div className="space-y-1.5">
                        <label htmlFor="public_phone" className="text-sm font-semibold text-slate-800">Nomor WhatsApp atau telepon <span className="font-normal text-slate-600">(opsional)</span></label>
                        <input {...field('public_phone')} type="tel" autoComplete="tel" maxLength={25} placeholder="Contoh: 081234567890" />
                        {error('public_phone')}
                    </div>
                </Section>

                <Section title="Galeri foto usaha">
                    <UmkmPhotoUploader existing={photos} fallback={photoUrl} form={form} />
                </Section>

                <Section title="Publikasi" description="Pilih bagaimana data usaha disimpan dan ditampilkan.">
                    {select('status', 'Status publikasi', Object.entries(statuses), false)}
                </Section>

                <div className="flex flex-wrap items-center justify-end gap-3">
                    <Link href={links.businesses} className={'inline-flex min-h-11 items-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-[#0B2A4A] hover:bg-slate-50 ' + focus}>Batal</Link>
                    <button type="submit" disabled={form.processing} className={'min-h-11 rounded-lg bg-[#1E5AA8] px-4 text-sm font-semibold text-white hover:bg-[#164785] disabled:opacity-65 ' + focus}>
                        {form.processing ? 'Menyimpan…' : editing ? 'Simpan perubahan' : 'Simpan UMKM'}
                    </button>
                </div>
            </form>
        </AdminLayout>
    );
}
