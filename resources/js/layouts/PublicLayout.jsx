import { Head } from '@inertiajs/react';
import PublicFooter from '../components/public/PublicFooter';
import PublicNavbar from '../components/public/PublicNavbar';

export default function PublicLayout({ layout, contentRef, children }) {
    return (
        <>
            <Head title={layout.title + ' - Sistem Informasi Geografis'} />
            <PublicNavbar {...layout} />
            <main ref={contentRef} className="flex-1">{children}</main>
            <PublicFooter {...layout} />
        </>
    );
}
