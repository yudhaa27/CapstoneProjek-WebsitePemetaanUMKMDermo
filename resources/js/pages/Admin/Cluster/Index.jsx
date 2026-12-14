
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '../../../layouts/AdminLayout';
import ClusterResults from '../../../components/admin/cluster/ClusterResults';
import {
    Metrics, RunStatus, ScrollTable, card, cell, cost, focus, heading, number, tableHead,
} from '../../../components/admin/cluster/ClusterPresentation';
import useGuardedSubmission from '../../../hooks/useGuardedSubmission';

const attributes = ['Jenis produk', 'Jangkauan pemasaran', 'Jenis pelayanan', 'Legalitas usaha', 'Status kepemilikan'];
const configurationNote = 'K-Modes mengelompokkan UMKM berdasarkan kesamaan lima karakteristik usaha. Koordinat digunakan untuk menempatkan penanda di peta.';
const navigationLink = 'inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-3 text-sm font-semibold text-[#164785] hover:bg-[#EAF3FB] motion-safe:transition-colors ' + focus;

function HistoryLink({ url, direction, children }) {
    return url ? (
        <Link href={url} rel={direction} preserveState preserveScroll className={navigationLink}>{children}</Link>
    ) : <span className="inline-flex min-h-11 items-center px-3 text-sm text-slate-600" aria-disabled="true">{children}</span>;
}

function ClusterHistory({ runs, pagination, resultId }) {
    return (
        <section className={card + ' space-y-3'} aria-labelledby="cluster-history">
            <h2 id="cluster-history" className={heading}>Riwayat clustering</h2>
            {runs.length > 0 ? (
                <ScrollTable id="cluster-history-table" label="Tabel riwayat clustering">
                    <table className="w-full min-w-[42rem] text-left text-sm">
                        <thead className={tableHead}>
                            <tr>
                                {['Run dan waktu mulai', 'Algoritma', 'Nilai k', 'Ukuran dataset tercatat', 'Skor dissimilarity', 'Status'].map(label => (
                                    <th key={label} scope="col" className={cell}>{label}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200 text-slate-700">
                            {runs.map(run => (
                                <tr key={run.id} className="hover:bg-slate-50 motion-safe:transition-colors">
                                    <th scope="row" className={cell + ' font-normal'}>
                                        <span className="block font-semibold text-slate-900">#{run.id}</span>
                                        <span className="block text-slate-600">{run.createdAt}</span>
                                    </th>
                                    <td className={cell}>{run.algorithm}</td>
                                    <td className={cell + ' tabular-nums'}>{number(run.clusterCount)}</td>
                                    <td className={cell + ' tabular-nums'}>{number(run.dataCount)}</td>
                                    <td className={cell + ' tabular-nums'}>{cost(run.cost)}</td>
                                    <td className={cell}>
                                        <RunStatus status={run.status} />
                                        {run.id === resultId && <p className="mt-1 text-xs font-semibold text-[#164785]">Hasil ditampilkan</p>}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ScrollTable>
            ) : (
                <p className="text-sm text-slate-600">{pagination.total ? 'Tidak ada run pada halaman ini.' : 'Belum ada riwayat clustering.'}</p>
            )}
            {(pagination.hasPages || pagination.currentPage > 1) && (
                <nav aria-label="Halaman riwayat clustering" className="flex flex-wrap items-center justify-between gap-2">
                    <p className="text-sm text-slate-700">
                        {runs.length > 0 && <span className="mr-2">Menampilkan {number(pagination.firstItem)}–{number(pagination.lastItem)} dari {number(pagination.total)} run.</span>}
                        <span aria-current="page" className="font-semibold text-[#0B2A4A]">Halaman {number(pagination.currentPage)}</span>
                    </p>
                    <div className="flex flex-wrap gap-1">
                        <HistoryLink url={pagination.previousUrl} direction="prev">Sebelumnya</HistoryLink>
                        <HistoryLink url={pagination.nextUrl} direction="next">Berikutnya</HistoryLink>
                    </div>
                </nav>
            )}
        </section>
    );
}

function LatestRun({ run, resultRun, processing }) {
    let notice = 'Belum pernah menjalankan clustering.';
    if (run?.status === 'running') notice = 'Proses ini masih tercatat berjalan.';
    if (run?.status === 'completed') notice = run.assignments.length
        ? 'Proses selesai dan penempatan sudah tercatat.'
        : 'Proses selesai tanpa penempatan yang tercatat.';
    if (run?.status === 'failed') notice = resultRun?.assignments?.length
        ? 'Proses clustering terakhir gagal. Hasil pengelompokan sebelumnya masih ditampilkan.'
        : 'Proses clustering terakhir gagal. Belum ada hasil pengelompokan yang tersedia.';
    if (run && !['running', 'completed', 'failed'].includes(run.status)) notice = 'Status proses belum tersedia.';

    return (
        <section className={card + ' space-y-3'} aria-labelledby="latest-cluster-run">
            <div className="flex flex-wrap items-center gap-x-3 gap-y-2">
                <h2 id="latest-cluster-run" className={heading}>Proses terbaru{run && ' · Run #' + run.id}</h2>
                {run && <RunStatus status={run.status} />}
            </div>
            <p className="text-sm text-slate-700">
                {processing ? 'Pengelompokan sedang dijalankan. Informasi di bawah mengikuti proses terakhir yang tercatat.' : notice}
                {!processing && resultRun && resultRun.id !== run?.id && ' Hasil admin: run #' + resultRun.id + '.'}
            </p>
            {run && (
                <dl className="grid gap-x-4 gap-y-2 text-sm sm:grid-cols-2 xl:grid-cols-4">
                    {[
                        ['Nilai k proses', number(run.clusterCount)],
                        ['Ukuran dataset tercatat', number(run.dataCount)],
                        ['Waktu mulai', run.createdAt],
                        ['Waktu selesai', run.completedAt ?? 'Belum tersedia'],
                    ].map(([label, value]) => (
                        <div key={label} className="min-w-0">
                            <dt className="text-slate-600">{label}</dt>
                            <dd className="wrap-anywhere font-semibold text-slate-900">{value}</dd>
                        </div>
                    ))}
                </dl>
            )}
        </section>
    );
}

export default function Index({ runs, pagination, latestRun, displayedResultRun, readyCount, totalCount, runUrl }) {
    const form = useForm('clustering-configuration', { k: '3' });
    const submit = useGuardedSubmission();
    const assignments = displayedResultRun?.id === latestRun?.id
        ? latestRun?.assignments ?? []
        : displayedResultRun?.assignments ?? [];

    function handleSubmit(event) {
        event.preventDefault();
        submit(form.post, runUrl, {
            preserveState: 'errors',
            preserveScroll: true,
            onError: errors => {
                if (errors.k) document.getElementById('k')?.focus();
            },
        });
    }

    return (
        <AdminLayout description={configurationNote}>
            <div className="mx-auto max-w-7xl space-y-4">
                <section className={card + ' space-y-4'} aria-labelledby="cluster-config">
                    <div>
                        <h2 id="cluster-config" className={heading}>Konfigurasi pengelompokan</h2>
                        <p className="mt-1 text-sm text-slate-600">Menjalankan K-Modes akan memproses ulang dataset yang tersedia.</p>
                    </div>
                    <div className="grid gap-4 lg:grid-cols-2">
                        <div>
                            <h3 className="text-sm font-semibold text-slate-800">Atribut pengelompokan</h3>
                            <ul className="mt-2 flex flex-wrap gap-2">
                                {attributes.map(label => <li key={label} className="rounded-md border border-[#DCE7F2] bg-[#F5FAFF] px-2.5 py-1 text-sm text-[#0B2A4A]">{label}</li>)}
                            </ul>
                        </div>
                        <form action={runUrl} onSubmit={handleSubmit} method="POST" className="min-w-0 space-y-2">
                            <label htmlFor="k" className="block text-sm font-semibold text-slate-800">Jumlah klaster (k)</label>
                            <div className="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                                <select id="k" name="k" value={form.data.k} disabled={form.processing}
                                    onChange={event => form.setData('k', event.target.value)}
                                    aria-invalid={Boolean(form.errors.k)} aria-describedby={form.errors.k ? 'k-hint k-error' : 'k-hint'}
                                    className={'min-h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-[#0B2A4A] aria-invalid:border-rose-700 ' + focus}>
                                    {[2, 3, 4, 5].map(k => <option key={k} value={k}>{k}</option>)}
                                </select>
                                <button type="submit" disabled={form.processing} aria-busy={form.processing}
                                    className={'min-h-11 rounded-lg bg-[#1E5AA8] px-4 py-2 text-sm font-semibold text-white hover:bg-[#164785] disabled:cursor-not-allowed disabled:bg-[#345575] motion-safe:transition-colors ' + focus}>
                                    {form.processing ? 'Sedang mengelompokkan UMKM…' : 'Jalankan K-Modes'}
                                </button>
                            </div>
                            <p id="k-hint" className="text-sm text-slate-600">Pilih nilai k antara 2 dan 5. Nilai yang dipakai dapat disesuaikan dengan jumlah data yang memenuhi syarat.</p>
                            {form.errors.k && <p id="k-error" className="text-sm font-semibold text-rose-800">{form.errors.k}</p>}
                            <div role="status" className="sr-only">{form.processing ? 'Sedang mengelompokkan UMKM…' : ''}</div>
                        </form>
                    </div>
                </section>

                <section className={card + ' space-y-3'} aria-labelledby="cluster-dataset">
                    <h2 id="cluster-dataset" className={heading}>Dataset saat ini</h2>
                    <p className="text-sm text-slate-600">Mencakup semua status publikasi. Kelengkapan dihitung dari isian database dan diperiksa lagi saat training.</p>
                    <Metrics className="grid-cols-2" items={[
                        ['Total UMKM', number(totalCount)],
                        ['UMKM dengan lima atribut terisi', number(readyCount)],
                    ]} />
                </section>

                <LatestRun run={latestRun} resultRun={displayedResultRun} processing={form.processing} />

                <p className="rounded-lg border border-[#DCE7F2] bg-[#F5FAFF] px-4 py-3 text-sm text-[#0B2A4A]">
                    Ringkasan dan tabel admin berasal dari satu run. Peta menampilkan penempatan terakhir per UMKM yang dipublikasikan dan memiliki koordinat, sehingga dapat memuat hasil dari beberapa run.
                </p>

                <ClusterResults run={displayedResultRun} assignments={assignments} />
                <ClusterHistory runs={runs} pagination={pagination} resultId={displayedResultRun?.id} />
            </div>
        </AdminLayout>
    );
}
