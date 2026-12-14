
const numberFormat = new Intl.NumberFormat('id-ID');
const costFormat = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8]';
export const card = 'min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5';
export const heading = 'text-base font-bold text-[#0B2A4A]';
export const tableHead = 'border-b border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700';
export const cell = 'wrap-anywhere px-3 py-2.5 align-top';

export function number(value) {
    return value == null ? 'Belum tersedia' : numberFormat.format(value);
}

export function cost(value) {
    return value == null ? 'Belum tersedia' : costFormat.format(Number(String(value).replaceAll(',', '')));
}

const statuses = {
    completed: ['Selesai', 'bg-emerald-100 text-emerald-900'],
    running: ['Berjalan', 'bg-[#EAF3FB] text-[#164785]'],
    failed: ['Gagal', 'bg-rose-100 text-rose-900'],
};

export function RunStatus({ status }) {
    const [label, tone] = statuses[status] ?? ['Status belum tersedia', 'bg-slate-100 text-slate-700'];

    return <span className={'inline-block rounded-full px-2.5 py-1 text-xs font-semibold ' + tone}>{label}</span>;
}

export function ScrollTable({ id, label, children }) {
    return (
        <>
            <p id={id + '-hint'} className="mb-2 text-sm text-slate-600 xl:sr-only">Gulir tabel ke samping untuk membaca kolom lainnya.</p>
            <div role="region" aria-label={label} aria-describedby={id + '-hint'} tabIndex={0}
                className={'overflow-x-auto rounded-lg border border-slate-200 ' + focus}>
                {children}
            </div>
        </>
    );
}

export function Metrics({ items, className = 'grid-cols-1 min-[480px]:grid-cols-2' }) {
    return (
        <dl className={'grid gap-2.5 ' + className}>
            {items.map(([label, value]) => (
                <div key={label} className="min-w-0 rounded-lg border border-slate-200 bg-[#F5FAFF] p-3">
                    <dt className="wrap-anywhere text-sm text-slate-700">{label}</dt>
                    <dd className="mt-1 wrap-anywhere text-lg font-bold text-[#0B2A4A]">{value}</dd>
                </div>
            ))}
        </dl>
    );
}
