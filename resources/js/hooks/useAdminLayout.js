import { usePage } from '@inertiajs/react';

export default function useAdminLayout() {
    return usePage().props.layout;
}
