import { Link } from '@inertiajs/react';
import useAdminLayout from '../../hooks/useAdminLayout';

export default function AdminLink({ section = 'businesses', ...props }) {
    const { react } = useAdminLayout();
    return react?.[section] ? <Link {...props} /> : <a {...props} />;
}
