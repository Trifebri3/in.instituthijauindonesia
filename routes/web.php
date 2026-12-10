<?php

use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SsoProviderController;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

// Smart Digital Access Portal Home (Internal & Public Mode)
Route::get('/', [PortalController::class, 'index'])->name('portal.home');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');

// Authentication & Smart Domain Detection
Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [PortalAuthController::class, 'loginLocal'])->name('login.local');
Route::get('/auth/google', [PortalAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [PortalAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/google/onetap', [PortalAuthController::class, 'handleGoogleOneTap'])->name('auth.google.onetap');
Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');

// Switch Mode (Internal <-> Public without logout)
Route::post('/mode/switch', [PortalAuthController::class, 'switchMode'])
    ->middleware('auth')
    ->name('portal.mode.switch');

// SSO Launch & Authorize Endpoints for Ecosystem Apps
Route::get('/sso/launch/{slug}', [SsoProviderController::class, 'launch'])->name('sso.launch');
Route::get('/sso/authorize', [SsoProviderController::class, 'authorizeRedirect'])->name('sso.authorize');
Route::get('/sso/elearning', fn () => redirect()->route('sso.launch', ['slug' => 'elearning']))->name('sso.elearning');
Route::get('/sso/program', fn () => redirect()->route('sso.launch', ['slug' => 'program']))->name('sso.program');
Route::get('/sso/alumni', fn () => redirect()->route('sso.launch', ['slug' => 'alumni']))->name('sso.alumni');
Route::get('/sso/forum', fn () => redirect()->route('sso.launch', ['slug' => 'forum']))->name('sso.forum');
Route::get('/sso/care', fn () => redirect()->route('sso.launch', ['slug' => 'care']))->name('sso.care');

// Super Admin Portal
Route::middleware(['auth', EnsureSuperAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminPortalController::class, 'index'])->name('index');
        Route::post('/applications', [AdminPortalController::class, 'storeApplication'])->name('apps.store');
        Route::put('/applications/{application}', [AdminPortalController::class, 'updateApplication'])->name('apps.update');
        Route::delete('/applications/{application}', [AdminPortalController::class, 'destroyApplication'])->name('apps.destroy');
        Route::post('/categories', [AdminPortalController::class, 'storeCategory'])->name('categories.store');
        Route::put('/users/{user}', [AdminPortalController::class, 'updateUser'])->name('users.update');
        Route::post('/announcements', [AdminPortalController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::post('/announcements/{announcement}/toggle', [AdminPortalController::class, 'toggleAnnouncement'])->name('announcements.toggle');
        Route::post('/settings', [AdminPortalController::class, 'updateSettings'])->name('settings.update');
    });
