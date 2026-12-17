<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PageEditorController as AdminPageEditorController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// PUBLIC FRONTEND ROUTES — DEBRUP AUTOMOBILE SOLUTION
// =========================================================================
Route::get('/language/{locale}', [LocaleController::class, 'switch'])->name('language.switch');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{bookingCode}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// =========================================================================
// HOSTINGER SHARED HOSTING SAFE MEDIA & STORAGE ROUTES
// Serves files from storage/app/public cleanly without relying on symlinks
// =========================================================================
$servePublicStorageFile = function (string $path) {
    $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    $fullPath = storage_path('app/public/' . $cleanPath);

    $realBase = realpath(storage_path('app/public'));
    $realFile = realpath($fullPath);

    if (! $realBase || ! $realFile || ! str_starts_with($realFile, $realBase) || ! is_file($realFile)) {
        abort(404);
    }

    $ext = strtolower(pathinfo($realFile, PATHINFO_EXTENSION));
    $mimeOverrides = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'mp4' => 'video/mp4',
        'm4v' => 'video/mp4',
        'webm' => 'video/webm',
        'mov' => 'video/quicktime',
        'ogg' => 'video/ogg',
        'ogv' => 'video/ogg',
    ];

    $headers = [
        'Cache-Control' => 'public, max-age=2592000',
        'Accept-Ranges' => 'bytes',
    ];

    if (isset($mimeOverrides[$ext])) {
        $headers['Content-Type'] = $mimeOverrides[$ext];
    }

    return response()->file($realFile, $headers);
};

Route::get('/media/{path}', $servePublicStorageFile)->where('path', '.*')->name('media.serve');
Route::get('/storage/{path}', $servePublicStorageFile)->where('path', '.*')->name('storage.fallback');

// =========================================================================
// ADMIN AUTHENTICATION & PROTECTED DASHBOARD ROUTES
// =========================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.home');

        // Product Management
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');
        Route::patch('products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggle-featured');

        // Category Management
        Route::resource('categories', AdminCategoryController::class)->except(['show']);

        // Booking Management
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
        Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

        // Homepage Hero Banners
        Route::resource('banners', AdminBannerController::class)->except(['show']);

        // Gallery Management
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);

        // Website Content & Settings
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Page-by-Page & Section-by-Section Website Studio
        Route::get('pages/{page?}', [AdminPageEditorController::class, 'edit'])->name('pages.edit');
        Route::post('pages/{page}', [AdminPageEditorController::class, 'update'])->name('pages.update');

        // Contact Form Enquiries
        Route::get('messages', [AdminSettingController::class, 'messages'])->name('messages.index');
        Route::patch('messages/{message}/read', [AdminSettingController::class, 'markMessageRead'])->name('messages.read');
        Route::delete('messages/{message}', [AdminSettingController::class, 'deleteMessage'])->name('messages.destroy');
    });
});
