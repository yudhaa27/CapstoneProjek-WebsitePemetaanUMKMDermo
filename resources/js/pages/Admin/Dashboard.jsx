import AdminLayout from '../../layouts/AdminLayout';
import useAdminLayout from '../../hooks/useAdminLayout';

const numberFormat = new Intl.NumberFormat('id-ID');
const percentFormat = new Intl.NumberFormat('id-ID', { style: 'percent', maximumFractionDigits: 1 });
const panel = 'min-w-0 rounded-xl border border-slate-200 bg-white shadow-sm';
const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
const action = 'inline-flex min-h-11 items-center justify-center rounded-lg px-2.5 text-sm font-semibold text-[#1E5AA8] hover:bg-[#EAF3FB] motion-safe:transition-colors ' + focus;
const heading = 'text-base font-bold text-[#0B2A4A]';
const count = value => numberFormat.format(value);

const icons = {
    total: 'M3 21h18M6 21V5h12v16M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4',
    published: 'm8 12 3 3 5-6M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z',
    coordinates: 'M20 10c0 6-8 11-8 11s-8-5-8-11a8 8 0 1 1 16 0ZM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z',
    groups: 'M9 3h6v6H9zM3 15h6v6H3zM15 15h6v6h-6zM12 9v3m-6 3v-3h12v3',
};

function Statistic({ label, value, description, icon, href }) {
    return (
        <section className={panel + ' flex flex-col gap-2 p-4'}>
            <div className="flex items-start justify-between gap-2">
                <h2 className="min-w-0 wrap-anywhere text-sm leading-snug font-semibold text-slate-700">{label}</h2>
                <span aria-hidden="true" className="grid size-8 shrink-0 place-items-center rounded-lg bg-[#EAF3FB] text-[#1E5AA8]">
                    <svg className="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" d={icons[icon]} /></svg>
                </span>
            </div>
            <p className={'wrap-anywhere font-bold text-[#0B2A4A] tabular-nums ' + (value == null ? 'text-base' : 'text-3xl leading-none')}>
                {value == null ? 'Belum ada proses' : count(value)}
            </p>
            {description && <p className="text-xs leading-relaxed text-slate-600">{description}</p>}
            {href && <a href={href} className={action + ' -ml-2.5 mt-auto self-start'}>Buka panel K-Modes</a>}
        </section>
    );
}

export default function Dashboard({ totalUmkm, publishedCount, draftCount, withCoordsCount, scaleCounts, categories, latestUmkms, latestClusterCount }) {
    const { links } = useAdminLayout();
    const withoutCoordinates = totalUmkm - withCoordsCount;
    const scales = [
        ['Mikro', scaleCounts.mikro, 'bg-[#1E5AA8]'],
        ['Kecil', scaleCounts.kecil, 'bg-[#3578B9]'],
        ['Menengah', scaleCounts.menengah, 'bg-[#0B2A4A]'],
    ];
    const scaleSubtotal = scales.reduce((sum, [, value]) => sum + value, 0);

    return (
        <div className="space-y-5 sm:space-y-6">
            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-4">
                <Statistic label="Total UMKM" value={totalUmkm} description="Mencakup seluruh status publikasi" icon="total" />
                <Statistic label="UMKM dipublikasikan" value={publishedCount} description={count(draftCount) + ' belum dipublikasikan'} icon="published" />
                <Statistic label="UMKM dengan koordinat terisi" value={withCoordsCount} description={count(withoutCoordinates) + ' belum lengkap koordinatnya'} icon="coordinates" />
                <Statistic label="Nilai k proses terakhir" value={latestClusterCount} icon="groups" href={links.cluster} />
            </div>

            <div className="grid min-w-0 gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-5">
                <section className={panel + ' p-4 sm:p-5'}>
                    <h2 className={heading}>UMKM menurut skala usaha</h2>
                    <p className="mt-1 text-xs leading-relaxed text-slate-600">Dari {count(totalUmkm)} UMKM, mencakup semua status publikasi.</p>
                    {totalUmkm > 0 ? (
                        <>
                            <ul className="mt-4 space-y-3.5">
                                {scales.map(([label, value, color]) => {
                                    const ratio = value / totalUmkm;
                                    return (
                                        <li key={label}>
                                            <div className="mb-1 flex flex-wrap justify-between gap-x-2 text-sm">
                                                <span className="font-semibold text-slate-700">{label}</span>
                                                <span className="text-slate-700 tabular-nums">{count(value)} · {percentFormat.format(ratio)}</span>
                                            </div>
                                            <div aria-hidden="true" className="h-2 overflow-hidden rounded-full bg-slate-100">
                                                <div className={'h-full rounded-full ' + color} style={{ width: Math.min(ratio * 100, 100) + '%' }} />
                                            </div>
                                        </li>
                                    );
                                })}
                            </ul>
                            {scaleSubtotal < totalUmkm && (
                                <p className="mt-3 text-xs text-slate-600">{count(totalUmkm - scaleSubtotal)} UMKM berada di luar tiga skala yang ditampilkan.</p>
                            )}
                        </>
                    ) : <p className="mt-4 text-sm text-slate-600">Belum ada data UMKM untuk ditampilkan.</p>}

                    <div className="mt-5 rounded-lg border border-[#DCE7F2] bg-[#F6F9FD] p-3.5">
                        <h3 className="text-sm font-bold text-[#0B2A4A]">Kelompok usaha (klaster)</h3>
                        <p className="mt-1 text-sm leading-relaxed text-slate-700">
                            K-Modes menggunakan lima atribut usaha untuk mengelompokkan UMKM berdasarkan kesamaan karakteristik.
                        </p>
                    </div>
                </section>

                <section className={panel + ' p-4 sm:p-5'}>
                    <h2 className={heading}>UMKM menurut kategori</h2>
                    <p className="mt-1 text-xs text-slate-600">Mencakup semua status publikasi.</p>
                    {categories.length > 0 ? (
                        <ul className="mt-4 grid gap-2.5 sm:grid-cols-2">
                            {categories.map(category => (
                                <li key={category.id} className="flex min-w-0 items-start justify-between gap-3 rounded-lg border border-slate-200 p-3">
                                    <div className="min-w-0">
                                        <p className="wrap-anywhere text-sm font-semibold text-[#0B2A4A]">{category.name}</p>
                                        {category.description && <p className="mt-0.5 wrap-anywhere text-xs leading-relaxed text-slate-600">{category.description}</p>}
                                    </div>
                                    <span className="shrink-0 rounded-md bg-[#EAF3FB] px-2 py-1 text-xs font-semibold text-[#0B2A4A] tabular-nums">{count(category.count)}</span>
                                </li>
                            ))}
                        </ul>
                    ) : <p className="mt-4 text-sm text-slate-600">Belum ada kategori usaha.</p>}
                </section>
            </div>

            <section className={panel}>
                <div className="flex flex-wrap items-center justify-between gap-x-3 border-b border-slate-200 px-4 py-3 sm:px-5">
                    <h2 id="recent-umkm" className={heading}>UMKM terbaru</h2>
                    <a href={links.businesses} className={action}>Lihat semua UMKM</a>
                </div>
                {latestUmkms.length > 0 && <p id="recent-umkm-hint" className="px-4 py-2 text-xs text-slate-600 xl:hidden">Geser tabel ke samping jika kolom belum terlihat.</p>}
                <div className={'max-w-full overflow-x-auto rounded-b-xl ' + focus}
                    role="region" aria-labelledby="recent-umkm" aria-describedby={latestUmkms.length ? 'recent-umkm-hint' : undefined} tabIndex={latestUmkms.length ? 0 : undefined}>
                    <table className={'w-full table-fixed text-left text-sm text-slate-700 ' + (latestUmkms.length ? 'min-w-[42rem]' : '')}>
                        <thead className="border-y border-slate-200 bg-slate-50 text-xs text-slate-700">
                            <tr>
                                <th scope="col" className="w-[28%] px-3 py-3 font-semibold">Nama usaha</th>
                                <th scope="col" className="w-[20%] px-3 py-3 font-semibold">Kategori</th>
                                <th scope="col" className="w-[15%] px-3 py-3 font-semibold">Skala / kanal</th>
                                <th scope="col" className="w-[19%] px-3 py-3 font-semibold">Koordinat</th>
                                <th scope="col" className="w-[18%] px-3 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {latestUmkms.length ? latestUmkms.map(item => (
                                <tr key={item.id} className="align-middle hover:bg-slate-50">
                                    <th scope="row" className="wrap-anywhere px-3 py-3 text-left font-semibold text-[#0B2A4A]">
                                        {item.name}
                                        {item.address && <span className="mt-0.5 block text-xs font-normal text-slate-600">{item.address}</span>}
                                    </th>
                                    <td className="wrap-anywhere px-3 py-3">{item.categoryName ?? '—'}</td>
                                    <td className="wrap-anywhere px-3 py-3 text-xs capitalize">
                                        {item.businessScale ?? '—'}
                                        {item.salesChannel && <span className="mt-0.5 block text-slate-600">{item.salesChannel}</span>}
                                    </td>
                                    <td className="px-3 py-3">
                                        <span className={'inline-block rounded-md px-2 py-1 text-xs font-medium ' + (item.hasCoordinates
                                            ? 'bg-[#EAF3FB] text-[#0B2A4A]' : 'bg-amber-50 text-amber-900')}>
                                            {item.hasCoordinates ? 'Koordinat terisi' : 'Koordinat belum lengkap'}
                                        </span>
                                    </td>
                                    <td className="px-2 py-1">
                                        <div className="flex flex-wrap justify-end">
                                            <a href={item.editUrl} aria-label={'Edit UMKM ' + item.name} className={action + ' min-w-11 px-1.5'}>Edit</a>
                                            <a href={item.detailUrl} aria-label={'Detail UMKM ' + item.name} className={action + ' min-w-11 px-1.5'}>Detail</a>
                                        </div>
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan="5" className="px-4 py-8 text-center text-sm text-slate-600">Belum ada data UMKM yang tersimpan.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    );
}

Dashboard.layout = page => <AdminLayout title="Ringkasan UMKM" description="Pantau data usaha, publikasi, dan pengelompokan UMKM Kelurahan Dermo.">{page}</AdminLayout>;
