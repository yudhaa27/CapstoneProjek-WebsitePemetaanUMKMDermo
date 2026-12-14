import { router } from '@inertiajs/react';

const key = 'business-profile.catalog-origin';
const visitOrigins = new WeakMap();

function internalPath(value, base) {
    if (typeof value !== 'string') return null;
    try {
        const url = new URL(value, base);
        if (url.origin !== window.location.origin || url.username || url.password) return null;
        return url;
    } catch {
        return null;
    }
}

export function rememberCatalogOrigin(page, origin) {
    if (page.component !== 'Public/Detail' || typeof origin !== 'string') return;
    const context = { profile: page.url, origin };
    visitOrigins.set(page.props, context);
    router.remember(context, key);
    window.dispatchEvent(new Event(key));
}

export function readCatalogOrigin(page, catalogUrl) {
    const context = visitOrigins.get(page.props) ?? page.rememberedState?.[key];
    if (context?.profile !== page.url) return catalogUrl;

    const catalog = internalPath(catalogUrl, window.location.origin);
    const origin = internalPath(context.origin, catalogUrl);
    return catalog && origin?.pathname === catalog.pathname ? origin.pathname + origin.search : catalogUrl;
}

export function subscribeToCatalogOrigin(callback) {
    window.addEventListener(key, callback);
    const removeNavigationListener = router.on('navigate', callback);
    return () => {
        window.removeEventListener(key, callback);
        removeNavigationListener();
    };
}
