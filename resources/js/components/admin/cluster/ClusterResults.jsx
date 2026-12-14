
import { Link } from '@inertiajs/react';
import { getClusterTheme } from '../../../map/clusterTheme';
import { Metrics, ScrollTable, card, cell, cost, focus, heading, number, tableHead } from './ClusterPresentation';

const percent = new Intl.NumberFormat('id-ID', { style: 'percent', maximumFractionDigits: 1 });
const fields = [
    ['productType', 'Jenis produk'],
    ['marketReach', 'Jangkauan pemasaran'],
    ['serviceType', 'Jenis pelayanan'],
    ['legalityLabel', 'Legalitas usaha'],
    ['ownershipLabel', 'Status kepemilikan'],
];

export default function ClusterResults({ run, assignments }) {
    const groups = new Map();
    for (const { cluster } of assignments) {
        if (cluster?.trim()) groups.set(cluster, (groups.get(cluster) ?? 0) + 1);
    }
    const distribution = [...groups].sort(([left], [right]) => left.localeCompare(right, 'id', { numeric: true }));
    const unlabeled = assignments.length - [...groups.values()].reduce((total, count) => total + count, 0);
    if (unlabeled > 0) distribution.push([null, unlabeled]);

    return (
        <>
            <section className={card + ' space-y-3'} aria-labelledby="cluster-summary">
                <h2 id="cluster-summary" className={heading}>Ringkasan hasil pengelompokan</h2>
                {!run ? <p className="text-sm text-slate-600">Belum ada hasil pengelompokan dari proses yang selesai.</p> : (
                    <>
                        <p className="text-sm text-slate-700">Run #{run.id}{run.completedAt && ' · Selesai ' + run.completedAt}</p>
                        <Metrics className="grid-cols-2 xl:grid-cols-4" items={[
                            ['Penempatan tercatat', number(assignments.length)],
                            ['Nilai k pada run hasil', number(run.clusterCount)],
                            ['Kelompok aktual', number(groups.size)],
                            ['Skor dissimilarity', cost(run.cost)],
                        ]} />
                        <p className="text-sm text-slate-600">Ukuran dataset tercatat pada run ini: {number(run.dataCount)} UMKM.</p>
                        <p className="text-sm text-slate-600">Skor dissimilarity menunjukkan tingkat ketidaksamaan berdasarkan perhitungan K-Modes, bukan persentase akurasi.</p>
                    </>
                )}
            </section>

            <section className={card + ' space-y-3'} aria-labelledby="cluster-distribution">
                <h2 id="cluster-distribution" className={heading}>Distribusi kelompok usaha</h2>
                {distribution.length === 0 ? <p className="text-sm text-slate-600">Belum ada penempatan untuk ditampilkan.</p> : (
                    <>
                        <p className="text-sm text-slate-600">Dari {number(assignments.length)} penempatan pada run #{run.id}.</p>
                        <ul className="space-y-3">
                            {distribution.map(([label, count]) => {
                                const theme = getClusterTheme(label);
                                const share = count / assignments.length;

                                return (
                                    <li key={label ?? ''} className="space-y-1.5">
                                        <div className="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 text-sm">
                                            <span className="min-w-0 wrap-anywhere font-semibold text-slate-800">{label || 'Label kelompok belum tersedia'}</span>
                                            <span className="shrink-0 text-slate-700">{number(count)} anggota · {percent.format(share)}</span>
                                        </div>
                                        <div aria-hidden="true" className="h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div className="h-full rounded-full" style={{ width: (share * 100) + '%', backgroundColor: theme.bg }} />
                                        </div>
                                    </li>
                                );
                            })}
                        </ul>
                    </>
                )}
            </section>

            <section className={card + ' space-y-3'} aria-labelledby="cluster-results">
                <h2 id="cluster-results" className={heading}>Hasil pengelompokan</h2>
                {run && <p className="text-sm font-semibold text-[#164785]">Run #{run.id}</p>}
                {!assignments.length ? <p className="text-sm text-slate-600">Belum ada penempatan UMKM pada hasil yang ditampilkan.</p> : (
                    <>
                        <p className="text-sm text-slate-600">Karakteristik usaha pada tabel mengikuti data UMKM saat ini dan dapat berbeda dari data saat proses clustering dijalankan.</p>
                        <ScrollTable id="assignment-table" label="Tabel hasil pengelompokan">
                            <table className="w-full min-w-[52rem] table-fixed text-left text-sm">
                                <thead className={tableHead}>
                                    <tr>
                                        <th scope="col" className={cell + ' w-[22%]'}>UMKM dan alamat</th>
                                        {fields.map(([key, label]) => <th key={key} scope="col" className={cell}>{label}</th>)}
                                        <th scope="col" className={cell + ' w-[18%]'}>Kelompok usaha</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 text-slate-700">
                                    {assignments.map(item => (
                                        <tr key={item.id} className="hover:bg-slate-50 motion-safe:transition-colors">
                                            <th scope="row" className={cell + ' font-normal'}>
                                                <Link href={item.businessUrl} aria-label={'Lihat detail UMKM ' + item.name}
                                                    className={'inline-flex min-h-11 items-center wrap-anywhere rounded-md font-semibold text-[#164785] hover:underline ' + focus}>
                                                    {item.name}
                                                </Link>
                                                <p className="text-slate-600">{item.address || 'Belum tersedia'}</p>
                                            </th>
                                            {fields.map(([key]) => <td key={key} className={cell}>{item[key]?.trim() || 'Belum tersedia'}</td>)}
                                            <td className={cell}>
                                                <span className="inline-flex items-baseline gap-1.5 font-semibold text-slate-800">
                                                    <span aria-hidden="true" className="size-2 shrink-0 rounded-full" style={{ backgroundColor: getClusterTheme(item.cluster).bg }} />
                                                    <span className="min-w-0 wrap-anywhere">{item.cluster || 'Belum tersedia'}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ScrollTable>
                    </>
                )}
            </section>
        </>
    );
}
