import { Link, usePage } from '@inertiajs/react';

export default function PublicLink({ group, ...props }) {
    const { layout } = usePage().props;
    return layout.react[group] ? <Link {...props} /> : <a {...props} />;
}
