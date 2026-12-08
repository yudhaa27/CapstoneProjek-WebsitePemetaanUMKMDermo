<?php

namespace App\View;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\UrlWindow;
use Inertia\Inertia;
use Inertia\Response;

final class AdminPage
{
    public static function render(Request $request, string $page, string $title, string $heading, array $props): Response
    {
        $user = $request->user();

        return Inertia::render("Admin/$page", [
            ...$props,
            'layout' => [
                'user' => [
                    'name' => $user->name ?? 'Admin',
                    'email' => $user->email ?? 'admin@dermo.id',
                    'initial' => strtoupper(substr($user->name ?? 'A', 0, 1)),
                ],
                'links' => [
                    'dashboard' => route('admin.dashboard'),
                    'businesses' => route('admin.umkm.index'),
                    'cluster' => route('admin.cluster.index'),
                    'map' => route('public.map'),
                    'home' => route('public.home'),
                    'create' => route('admin.umkm.create'),
                    'logout' => route('logout'),
                ],
                'react' => [
                    'dashboard' => config('frontend.react_admin_dashboard'),
                    'businesses' => config('frontend.react_admin_umkm'),
                    'cluster' => config('frontend.react_admin_clustering'),
                ],
                'section' => $request->routeIs('admin.cluster.*') ? 'cluster' : 'businesses',
                'title' => $title,
                'heading' => $heading,
                'logoUrl' => asset('images/logo-kelurahan-dermo.png'),
                'csrfToken' => $request->session()->token(),
                'success' => $request->session()->get('success'),
                'error' => $request->routeIs('admin.cluster.*') && $request->session()->has('error')
                    ? ($request->session()->get('clustering_public_error') ?? 'Gagal menjalankan clustering. Periksa log aplikasi.')
                    : $request->session()->get('error'),
                'validationErrors' => $request->session()->get('errors')?->all() ?? [],
            ],
        ])->withViewData('adminTitle', $title);
    }

    public static function pagination(LengthAwarePaginator $paginator): array
    {
        $window = UrlWindow::make($paginator);
        $pages = collect([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ])->filter()->flatMap(fn ($part) => is_array($part)
            ? collect($part)->map(fn ($url, $page) => [
                'page' => $page,
                'url' => $url,
                'label' => __('Go to page :page', ['page' => $page]),
            ])->values()
            : [['page' => $part]])->values();

        return [
            'total' => $paginator->total(),
            'currentPage' => $paginator->currentPage(),
            'firstItem' => $paginator->firstItem(),
            'lastItem' => $paginator->lastItem(),
            'count' => $paginator->count(),
            'hasPages' => $paginator->hasPages(),
            'previousUrl' => $paginator->previousPageUrl(),
            'nextUrl' => $paginator->nextPageUrl(),
            'pages' => $pages,
            'labels' => [
                'navigation' => __('Pagination Navigation'),
                'previous' => html_entity_decode(__('pagination.previous')),
                'next' => html_entity_decode(__('pagination.next')),
                'showing' => __('Showing'),
                'to' => __('to'),
                'of' => __('of'),
                'results' => __('results'),
            ],
        ];
    }
}
