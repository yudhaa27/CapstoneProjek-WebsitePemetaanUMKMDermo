<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClusterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UmkmController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\HandleDashboardInertiaRequests;
use App\Http\Middleware\HandleAdminManagementInertiaRequests;
use App\Http\Middleware\HandlePublicInertiaRequests;
use App\Http\Middleware\HandleLoginInertiaRequests;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Pemetaan UMKM Kelurahan Dermo
|--------------------------------------------------------------------------
*/

// ==========================================
// RUTE PUBLIK (Pengunjung Tanpa Perlu Login)
// ==========================================
Route::get('/', [PublicController::class, 'home'])->middleware(HandlePublicInertiaRequests::class)->name('public.home');
Route::get('/peta', [PublicController::class, 'map'])->middleware(HandlePublicInertiaRequests::class)->name('public.map');
Route::get('/api/peta-data', [PublicController::class, 'mapData'])->name('api.map.data');
Route::middleware(HandlePublicInertiaRequests::class)->group(function () {
    Route::get('/umkm', [PublicController::class, 'list'])->name('public.list');
    Route::get('/umkm/{slug}', [PublicController::class, 'detail'])->name('public.detail');
});

// ==========================================
// RUTE AUTENTIKASI ADMIN
// ==========================================
Route::middleware(HandleLoginInertiaRequests::class)->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE ADMIN (Memerlukan Autentikasi)
// ==========================================
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(HandleDashboardInertiaRequests::class)
        ->name('dashboard');
    
    // CRUD UMKM & Smart Location Resolver
    Route::post('/umkm/resolve-location', [UmkmController::class, 'resolveLocation'])->name('umkm.resolve-location');
    Route::resource('umkm', UmkmController::class)->middleware(HandleAdminManagementInertiaRequests::class);

    // K-Modes Clustering
    Route::middleware(HandleAdminManagementInertiaRequests::class)->group(function () {
        Route::get('/cluster', [ClusterController::class, 'index'])->name('cluster.index');
        Route::post('/cluster/run', [ClusterController::class, 'run'])->name('cluster.run');
    });
});
