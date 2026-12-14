import { useRef } from 'react';
import { Link } from '@inertiajs/react';
import AdminLayout from '../../../layouts/AdminLayout';
import AdminBusinessPhoto from '../../../components/admin/AdminBusinessPhoto';
import useAdminLayout from '../../../hooks/useAdminLayout';
import useAdminLeaflet from '../../../hooks/useAdminLeaflet';

const statusLabels = { published: 'Terpublikasi', draft: 'Draf', archived: 'Arsip' };
const action = 'inline-flex min-h-11 items-center rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-[#0B2A4A] hover:bg-[#EAF3FB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const card = 'min-w-0 space-y-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6';

function Facts({ items }) {
    return (
        <dl className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {items.map(([label, value]) => (
                <div key={label} className="min-w-0 rounded-lg border border-slate-200 bg-slate-50 p-3">
                    <dt className="text-sm text-slate-700">{label}</dt>
                    <dd className="mt-0.5 wrap-anywhere text-sm font-semibold text-slate-900">{value ?? 'Belum diisi'}</dd>
                </div>
            ))}
        </dl>
    );
}

export default function Show({ business }) {
    const { links } = useAdminLayout();
    const mapRef = useRef(null);
    useAdminLeaflet(mapRef, {
        latitude: business.location?.[0], longitude: business.location?.[1], zoom: 16,
        name: business.name, address: business.address,
    });

    const photos = business.photos.length ? business.photos
        : business.photoUrl ? [{ id: 'legacy', src: business.photoUrl, primary: true }] : [];

    return (
        <AdminLayout>
            <div className="mx-auto max-w-5xl space-y-4">
                <section className={card}>
                    <div className="flex flex-wrap items-start justify-between gap-3">
                        <div className="min-w-0 space-y-1">
                            <p className="wrap-anywhere text-sm font-semibold text-[#164785]">{business.category ?? 'Kategori belum tersedia'} · {statusLabels[business.status]}</p>
                            <h2 className="wrap-anywhere text-xl font-bold text-[#0B2A4A]">{business.name}</h2>
                            <p className="text-sm text-slate-600">Ditambahkan {business.createdAt} · ID #{business.id}</p>
                        </div>
                        <div className="flex flex-wrap gap-2">
                            <Link href={links.businesses} className={action}>Kembali ke daftar</Link>
                            <Link href={business.editUrl} className={action}>Edit UMKM</Link>
                            {business.status === 'published' && <a href={business.publicUrl} target="_blank" rel="noopener" className={action}>Lihat profil publik</a>}
                        </div>
                    </div>
                    <p className="wrap-anywhere whitespace-pre-line text-sm text-slate-700">{business.description || 'Deskripsi usaha belum tersedia.'}</p>
                    <Facts items={[
                        ['Alamat', business.address],
                        ['WhatsApp atau telepon', business.phone],
                        ['Skala usaha', business.scale],
                        ['Metode penjualan', business.salesChannel],
                    ]} />
                </section>

                <section className={card}>
                    <div>
                        <h2 className="font-bold text-[#0B2A4A]">Karakteristik usaha</h2>
                        <p className="wrap-anywhere text-sm text-slate-600">{business.cluster ? 'Kelompok usaha · ' + business.cluster : 'Belum dikelompokkan'}</p>
                    </div>
                    <Facts items={[
                        ['Jenis produk', business.productType],
                        ['Jangkauan pemasaran', business.marketReach],
                        ['Jenis layanan', business.serviceType],
                        ['Legalitas', business.legalityLabel],
                        ['Kepemilikan', business.ownershipLabel],
                    ]} />
                </section>

                <section className={card}>
                    <h2 className="font-bold text-[#0B2A4A]">Galeri foto usaha</h2>
                    {photos.length ? (
                        <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            {photos.map((photo, index) => (
                                <li key={photo.id} className="min-w-0 space-y-2">
                                    <AdminBusinessPhoto src={photo.src} alt={'Foto ' + (index + 1) + ' ' + business.name}
                                        fallback="Foto tidak dapat dimuat" className="aspect-[4/3] w-full rounded-lg border border-slate-200" />
                                    <p className="text-sm text-slate-700">{photo.primary ? 'Foto utama' : 'Foto pendukung'}</p>
                                </li>
                            ))}
                        </ul>
                    ) : <p className="text-sm text-slate-600">Foto usaha belum tersedia.</p>}
                </section>

                <section className={card}>
                    <h2 className="font-bold text-[#0B2A4A]">Lokasi usaha</h2>
                    {business.location ? (
                        <>
                            <p className="text-sm text-slate-700">{business.coordinateText}</p>
                            <div id="detail-map" ref={mapRef} role="region" aria-label="Peta lokasi usaha"
                                className="isolate h-64 w-full overflow-hidden rounded-xl border border-slate-200" />
                        </>
                    ) : <p className="text-sm text-slate-600">Koordinat belum lengkap.</p>}
                </section>
            </div>
        </AdminLayout>
    );
}
