import { useState } from 'react';

export default function AdminBusinessPhoto({ src, alt, fallback, className }) {
    const [failed, setFailed] = useState(null);

    return src && src !== failed
        ? <img src={src} alt={alt} loading="lazy" className={className + ' object-cover'} onError={() => setFailed(src)} />
        : <div className={className + ' grid place-items-center bg-[#EAF3FB] text-center text-sm font-semibold text-[#164785]'}>{fallback}</div>;
}

