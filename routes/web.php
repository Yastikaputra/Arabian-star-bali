<?php

use App\Http\Controllers\Admin\AirportZoneController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Default redirect to /ar
Route::get('/', fn () => redirect('/ar'));
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/currency/{currency}', [PublicController::class, 'switchCurrency'])
    ->where(['currency' => 'USD|SAR|AED|IDR'])
    ->name('currency.switch');

// Admin Authentication & Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('packages', PackageController::class)->except(['show']);
        Route::patch('packages/{package}/toggle-active', [PackageController::class, 'toggleActive'])->name('packages.toggle-active');
        Route::patch('packages/{package}/toggle-popular', [PackageController::class, 'togglePopular'])->name('packages.toggle-popular');

        Route::resource('vehicles', VehicleController::class)->except(['show']);
        Route::patch('vehicles/{vehicle}/toggle-active', [VehicleController::class, 'toggleActive'])->name('vehicles.toggle-active');

        Route::resource('airport-zones', AirportZoneController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('airport-zones/{airportZone}/toggle-active', [AirportZoneController::class, 'toggleActive'])->name('airport-zones.toggle-active');

        Route::post('gallery/import-zip', [GalleryController::class, 'importZip'])->name('gallery.import-zip');
        Route::resource('gallery', GalleryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('gallery/{gallery}/toggle-active', [GalleryController::class, 'toggleActive'])->name('gallery.toggle-active');

        Route::resource('reviews', ReviewController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('reviews/{review}/toggle-active', [ReviewController::class, 'toggleActive'])->name('reviews.toggle-active');

        Route::resource('drivers', DriverController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('drivers/{driver}/toggle-active', [DriverController::class, 'toggleActive'])->name('drivers.toggle-active');

        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}/read', [ContactMessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::put('account/password', [AuthController::class, 'updatePassword'])->name('account.password');
    });
});

// Localized Public Routes (/ar/* and /en/*)
Route::prefix('{locale}')
    ->where(['locale' => 'en|ar'])
    ->middleware('set.locale')
    ->group(function () {
        Route::get('/', [PublicController::class, 'home'])->name('home');
        Route::get('/cars', [PublicController::class, 'cars'])->name('cars.index');
        Route::get('/tour-ideas', [PublicController::class, 'tourIdeas'])->name('tour-ideas.index');
        Route::get('/tour-ideas/{slug}', [PublicController::class, 'tourIdeaShow'])->name('tour-ideas.show');
        Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery.index');
        Route::get('/things-to-do', [PublicController::class, 'thingsToDo'])->name('things-to-do.index');
        Route::get('/about', [PublicController::class, 'about'])->name('about');
        Route::get('/how-to-book', [PublicController::class, 'howToBook'])->name('how-to-book');
        Route::get('/contact', [PublicController::class, 'contact'])->name('contact.index');
        Route::post('/contact', [PublicController::class, 'storeContact'])->name('contact.store');

        // Legacy redirects
        Route::get('/packages', [PublicController::class, 'packages'])->name('packages.index');
        Route::get('/packages/{slug}', [PublicController::class, 'packageShow'])->name('packages.show');
        Route::get('/airport-transfer', [PublicController::class, 'airportTransfer'])->name('airport-transfer.index');
    });
