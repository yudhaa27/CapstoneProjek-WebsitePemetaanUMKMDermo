import { useForm } from '@inertiajs/react';
import useGuardedSubmission from '../../hooks/useGuardedSubmission';

export default function UmkmDeleteButton({ business }) {
    const form = useForm();
    const submit = useGuardedSubmission();

    function remove(event) {
        event.preventDefault();
        if (form.processing || !window.confirm('Apakah Anda yakin ingin menghapus data UMKM ' + business.name + '? Tindakan ini tidak dapat dibatalkan.')) return;
        submit(form.delete, business.deleteUrl, { preserveScroll: true });
    }

    return (
        <form action={business.deleteUrl} method="POST" onSubmit={remove} className="inline">
            <button type="submit" disabled={form.processing} className="inline-flex size-11 items-center justify-center rounded-lg text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700" aria-label={'Hapus UMKM ' + business.name} title="Hapus data">
                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </form>
    );
}
