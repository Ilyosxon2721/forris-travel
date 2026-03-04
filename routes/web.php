<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogPublicController;
use App\Http\Controllers\BookingController as PublicBookingController;
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\FlightsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StaticController;
use App\Http\Controllers\ToursController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════
// PUBLIC FRONTEND
// ═══════════════════════════════════════════════

Route::get('/', [HomeController::class, 'index'])->name('home');

// SEO
Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /cabinet\nSitemap: " . url('/sitemap.xml');
    return response($content, 200)->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');
    if (! file_exists($path)) {
        Artisan::call('sitemap:generate');
    }
    return response()->file($path, ['Content-Type' => 'application/xml']);
});

// Tours
Route::get('/tours', [ToursController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [ToursController::class, 'show'])->name('tours.show');

// Flights
Route::get('/flights', [FlightsController::class, 'index'])->name('flights.index');

// Hotels
Route::get('/hotels', [HotelsController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{slug}', [HotelsController::class, 'show'])->name('hotels.show');

// Blog
Route::get('/blog', [BlogPublicController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogPublicController::class, 'show'])->name('blog.show');

// Static pages
Route::get('/about', [StaticController::class, 'about'])->name('about');
Route::get('/contacts', [StaticController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [StaticController::class, 'contactSubmit'])->name('contacts.submit');
Route::get('/visa', [StaticController::class, 'visa'])->name('visa.index');
Route::post('/visa', [StaticController::class, 'visaSubmit'])->name('visa.submit');

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['ru', 'uz', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// ═══════════════════════════════════════════════
// PAYMENT (initiate + return)
// ═══════════════════════════════════════════════

Route::middleware('auth')->prefix('payment')->name('payment.')->group(function () {
    Route::get('/click/{booking}', [PaymentController::class, 'clickRedirect'])->name('click');
    Route::get('/payme/{booking}', [PaymentController::class, 'paymeRedirect'])->name('payme');
    Route::get('/return', [PaymentController::class, 'returnPage'])->name('return');
});

// ═══════════════════════════════════════════════
// AUTH
// ═══════════════════════════════════════════════

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ═══════════════════════════════════════════════
// CABINET (личный кабинет)
// ═══════════════════════════════════════════════

// Booking wizard (auth required)
Route::middleware('auth')->prefix('booking')->name('booking.')->group(function () {
    Route::get('/tour/{tour}', [PublicBookingController::class, 'selectTour'])->name('tour.select');
    Route::get('/passengers', [PublicBookingController::class, 'passengers'])->name('passengers');
    Route::post('/summary', [PublicBookingController::class, 'summary'])->name('summary');
    Route::post('/promo', [PublicBookingController::class, 'applyPromo'])->name('promo');
    Route::post('/confirm', [PublicBookingController::class, 'confirm'])->name('confirm');
    Route::get('/success/{booking}', [PublicBookingController::class, 'success'])->name('success');
});

// Cabinet (личный кабинет)
Route::middleware('auth')->prefix('cabinet')->name('cabinet.')->group(function () {
    Route::get('/', [CabinetController::class, 'index'])->name('index');
    Route::get('/bookings', [CabinetController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{booking}', [CabinetController::class, 'bookingShow'])->name('booking.show');
    Route::get('/profile', [CabinetController::class, 'profile'])->name('profile');
    Route::put('/profile', [CabinetController::class, 'profileUpdate'])->name('profile.update');
    Route::put('/password', [CabinetController::class, 'passwordUpdate'])->name('password.update');
});

// ═══════════════════════════════════════════════
// ADMIN CMS
// ═══════════════════════════════════════════════

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // ── Catalog ──────────────────────────────

    // Tours
    Route::resource('tours', TourController::class)->except(['show']);
    Route::post('/tours/bulk', [TourController::class, 'bulkAction'])->name('tours.bulk');
    Route::post('/tours/{tour}/images', [TourController::class, 'uploadImage'])->name('tours.images.upload');
    Route::delete('/tours/{tour}/images/{image}', [TourController::class, 'deleteImage'])->name('tours.images.delete');
    Route::post('/tours/{tour}/images/{image}/main', [TourController::class, 'setMainImage'])->name('tours.images.main');

    // Hotels
    Route::resource('hotels', HotelController::class)->except(['show']);
    Route::post('/hotels/{hotel}/images', [HotelController::class, 'uploadImage'])->name('hotels.images.upload');
    Route::delete('/hotels/{hotel}/images/{image}', [HotelController::class, 'deleteImage'])->name('hotels.images.delete');
    Route::post('/hotels/{hotel}/images/{image}/main', [HotelController::class, 'setMainImage'])->name('hotels.images.main');

    // Flights
    Route::resource('flights', FlightController::class)->except(['show']);

    // ── Sales ────────────────────────────────

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/export', [BookingController::class, 'export'])->name('bookings.export');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::patch('/bookings/{booking}/manager', [BookingController::class, 'assignManager'])->name('bookings.assignManager');
    Route::patch('/bookings/{booking}/notes', [BookingController::class, 'updateNotes'])->name('bookings.updateNotes');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
    Route::patch('/users/{user}/role', [UserController::class, 'changeRole'])->name('users.role');

    // Payments
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    // ── Content ──────────────────────────────

    // Blog
    Route::resource('blog', BlogController::class)->except(['show']);

    // Visa requests
    Route::get('/visa', [VisaController::class, 'index'])->name('visa.index');
    Route::get('/visa/{visa}', [VisaController::class, 'show'])->name('visa.show');
    Route::patch('/visa/{visa}/status', [VisaController::class, 'updateStatus'])->name('visa.status');
    Route::patch('/visa/{visa}/notes', [VisaController::class, 'updateNotes'])->name('visa.notes');
    Route::patch('/visa/{visa}/manager', [VisaController::class, 'assignManager'])->name('visa.manager');
    Route::delete('/visa/{visa}', [VisaController::class, 'destroy'])->name('visa.destroy');

    // Promo codes
    Route::resource('promo', PromoController::class)->except(['show']);
    Route::post('/promo/{promo}/toggle', [PromoController::class, 'toggle'])->name('promo.toggle');

    // Banners
    Route::resource('banners', BannerController::class)->except(['show']);
    Route::post('/banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');

    // ── System ───────────────────────────────

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
