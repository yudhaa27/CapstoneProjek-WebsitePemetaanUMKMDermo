
import { useEffect, useState } from 'react';

const button = 'inline-flex min-h-11 items-center rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-[#0B2A4A] hover:bg-[#EAF3FB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1E5AA8] disabled:opacity-65';
const supported = ['image/jpeg', 'image/png', 'image/webp'];
const limit = 5;
const sizeLimit = 2 * 1024 * 1024;

function fingerprint(file) {
    return [file.name, file.size, file.lastModified].join(':');
}

function Preview({ src, file, alt }) {
    const [objectUrl, setObjectUrl] = useState(null);
    const [failed, setFailed] = useState(null);
    useEffect(() => {
        if (!file) return;
        const url = URL.createObjectURL(file);
        setObjectUrl(url);
        return () => URL.revokeObjectURL(url);
    }, [file]);

    const image = file ? objectUrl : src;
    return (
        <div className="grid aspect-[4/3] place-items-center overflow-hidden rounded-lg bg-slate-100 text-sm text-slate-700">
            {image && failed !== image
                ? <img src={image} alt={alt} className="size-full object-cover" onError={() => setFailed(image)} />
                : <span>Pratinjau tidak tersedia</span>}
        </div>
    );
}

export default function UmkmPhotoUploader({ existing, fallback, form }) {
    const [messages, setMessages] = useState([]);
    const { photos, remove_photo_ids: removed, primary_photo_id: primaryId, primary_photo_index: primaryIndex } = form.data;
    const retained = existing.filter(photo => !removed.includes(photo.id));
    const legacy = existing.length === 0 && fallback;
    const total = retained.length + photos.length + Number(Boolean(legacy));
    const defaultPrimary = retained.find(photo => photo.primary) ?? retained[0];
    const activeId = primaryId ?? (primaryIndex == null ? defaultPrimary?.id : null);
    const activeIndex = primaryIndex ?? (activeId == null && !legacy ? 0 : null);
    const errors = form.errors;
    const fieldErrors = [errors.photo, errors.photos, errors.remove_photo_ids, errors.primary_photo_id, errors.primary_photo_index].filter(Boolean);

    function clearPhotoErrors() {
        const keys = Object.keys(errors).filter(key => key === 'photos' || key.startsWith('photos.'));
        if (keys.length > 0) form.clearErrors(...keys);
    }

    function addFiles(files) {
        if (form.processing) return;
        const additions = [];
        const invalid = [];
        const known = new Set(photos.map(fingerprint));
        for (const file of files) {
            if ((!supported.includes(file.type) && (file.type || !/\.(jpe?g|png|webp)$/i.test(file.name))) || file.size === 0) {
                invalid.push(file.name + ' · Gunakan file JPG, JPEG, PNG, atau WebP yang valid.');
            } else if (file.size > sizeLimit) {
                invalid.push(file.name + ' · Ukuran melebihi 2 MB.');
            } else if (known.has(fingerprint(file))) {
                invalid.push(file.name + ' · Foto ini sudah dipilih.');
            } else if (total + additions.length >= limit) {
                invalid.push(file.name + ' · Batas 5 foto sudah tercapai.');
            } else {
                known.add(fingerprint(file));
                additions.push(file);
            }
        }
        setMessages(invalid);
        clearPhotoErrors();
        if (additions.length) form.setData('photos', [...photos, ...additions]);
    }

    function selectPrimary(id, index) {
        form.setData(data => ({ ...data, primary_photo_id: id, primary_photo_index: index }));
        form.clearErrors('primary_photo_id', 'primary_photo_index');
    }

    function removeNew(index) {
        form.setData(data => ({
            ...data,
            photos: data.photos.filter((_, position) => position !== index),
            primary_photo_index: primaryIndex === index ? null : primaryIndex > index ? primaryIndex - 1 : primaryIndex,
        }));
        clearPhotoErrors();
    }

    function toggleExisting(id) {
        const undo = removed.includes(id);
        if (undo && total >= limit) {
            setMessages(['Kurangi foto baru sebelum mengembalikan foto ini.']);
            return;
        }
        setMessages([]);
        form.setData(data => ({
            ...data,
            remove_photo_ids: undo ? removed.filter(value => value !== id) : [...removed, id],
            primary_photo_id: !undo && primaryId === id ? null : primaryId,
        }));
        form.clearErrors('remove_photo_ids', 'primary_photo_id', 'photos');
    }

    function card({ key, label, file, src, primary, pending, select, remove, error }) {
        return (
            <li key={key} className={'min-w-0 space-y-2 rounded-xl border p-2.5 ' + (primary ? 'border-[#1E5AA8] bg-[#F5FAFF]' : 'border-slate-200')}>
                <Preview file={file} src={src} alt={label} />
                <p className="wrap-anywhere text-sm font-semibold text-slate-800">{label}</p>
                {primary && <p className="text-sm font-semibold text-[#164785]">Foto utama</p>}
                {pending && <p className="text-sm text-slate-700">Akan dihapus saat disimpan</p>}
                {error && <p role="alert" className="wrap-anywhere text-sm text-red-800">{error}</p>}
                <div className="flex flex-wrap gap-2">
                    {!primary && !pending && select && <button type="button" className={button} disabled={form.processing} onClick={select} aria-label={'Jadikan utama: ' + label}>Jadikan utama</button>}
                    {remove && <button type="button" className={button} disabled={form.processing} onClick={remove}
                        aria-label={(pending ? 'Batalkan penghapusan: ' : 'Hapus foto: ') + label}>{pending ? 'Batalkan hapus' : 'Hapus foto'}</button>}
                </div>
            </li>
        );
    }

    return (
        <div className="space-y-3">
            <div className="space-y-2 rounded-xl border border-dashed border-[#8BA9C4] bg-[#F5FAFF] p-3 sm:p-4"
                onDragOver={event => event.preventDefault()}
                onDrop={event => { event.preventDefault(); addFiles(event.dataTransfer.files); }}>
                <p id="photo-limits" className="text-sm text-slate-700">Maksimal 5 foto. Maksimal 2 MB per foto. Format JPG, JPEG, PNG, atau WebP.</p>
                <input id="photos" type="file" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    disabled={form.processing} aria-describedby="photo-limits photo-count" aria-invalid={fieldErrors.length > 0}
                    className="peer sr-only"
                    onChange={event => { addFiles(event.target.files); event.target.value = ''; }} />
                <label htmlFor="photos" className="inline-flex min-h-11 cursor-pointer items-center rounded-lg bg-[#1E5AA8] px-3 text-sm font-semibold text-white hover:bg-[#164785] peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#1E5AA8] peer-disabled:cursor-not-allowed peer-disabled:opacity-65">
                    Pilih atau seret foto
                </label>
                <p id="photo-count" role="status" className="text-sm font-semibold text-slate-700">{total} dari 5 foto akan disimpan</p>
            </div>
            {[...fieldErrors, ...messages].length > 0 && (
                <ul role="alert" className="list-disc space-y-1 pl-5 text-sm text-red-800">
                    {[...fieldErrors, ...messages].map((message, index) => <li key={index} className="wrap-anywhere">{message}</li>)}
                </ul>
            )}
            {form.progress && (
                <div className="flex flex-wrap items-center gap-2 text-sm text-slate-700">
                    <label htmlFor="photo-progress">Progres unggah</label>
                    <progress id="photo-progress" max="100" value={form.progress.percentage ?? 0} />
                    <span>{form.progress.percentage ?? 0}%</span>
                </div>
            )}
            {(existing.length > 0 || photos.length > 0 || legacy) && (
                <ul className="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    {legacy && card({ key: 'legacy', label: 'Foto lama', src: fallback, primary: activeIndex == null })}
                    {existing.map((photo, index) => card({
                        key: photo.id, src: photo.src, label: 'Foto tersimpan ' + (index + 1), primary: activeId === photo.id,
                        pending: removed.includes(photo.id), select: () => selectPrimary(photo.id, null),
                        remove: () => toggleExisting(photo.id),
                    }))}
                    {photos.map((file, index) => card({
                        key: fingerprint(file), file, label: file.name, primary: index === activeIndex,
                        select: () => selectPrimary(null, index), remove: () => removeNew(index), error: errors['photos.' + index],
                    }))}
                </ul>
            )}
        </div>
    );
}
