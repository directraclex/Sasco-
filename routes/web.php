<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RiderController;
use Illuminate\Support\Facades\Route;

/* ---------- Public Blade pages ---------- */
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/how-it-works', fn () => app(PublicController::class)->page('how'))->name('how');
Route::get('/for-riders', fn () => app(PublicController::class)->page('riders'))->name('riders');
Route::get('/for-drivers', fn () => app(PublicController::class)->page('drivers'))->name('drivers');
Route::get('/pricing', fn () => app(PublicController::class)->page('pricing'))->name('pricing');
Route::get('/safety', fn () => app(PublicController::class)->page('safety'))->name('safety');
Route::get('/about', fn () => app(PublicController::class)->page('about'))->name('about');
Route::get('/faq', fn () => app(PublicController::class)->page('faq'))->name('faq');
Route::get('/routes', [PublicController::class, 'corridors'])->name('corridors');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeLead'])->name('contact.store');
Route::post('/waitlist', [PublicController::class, 'storeLead'])->name('waitlist');

/* ---------- Auth ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    /* Shared account */
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [AccountController::class, 'updateProfile']);
    Route::get('/account/verification', [AccountController::class, 'verification'])->name('account.verification');
    Route::post('/account/verification', [AccountController::class, 'storeVerification']);
    Route::get('/account/support', [AccountController::class, 'support'])->name('account.support');
    Route::post('/account/support', [AccountController::class, 'storeSupport']);

    /* Rider */
    Route::middleware('role:rider')->prefix('rider')->name('rider.')->group(function () {
        Route::get('/', [RiderController::class, 'dashboard'])->name('dashboard');
        Route::get('/trips', [RiderController::class, 'trips'])->name('trips');
        Route::post('/trips/{trip}/book', [RiderController::class, 'book'])->name('book');
        Route::get('/bookings', [RiderController::class, 'bookings'])->name('bookings');
        Route::post('/bookings/{booking}/cancel', [RiderController::class, 'cancelBooking'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/pay', [RiderController::class, 'payBooking'])->name('bookings.pay');
        Route::post('/bookings/{booking}/review', [RiderController::class, 'review'])->name('bookings.review');
        Route::get('/request', [RiderController::class, 'requestForm'])->name('request');
        Route::post('/request', [RiderController::class, 'storeRequest'])->name('request.store');
        Route::get('/payments', [RiderController::class, 'payments'])->name('payments');
    });

    /* Driver */
    Route::middleware('role:driver')->prefix('driver')->name('driver.')->group(function () {
        Route::get('/', [DriverController::class, 'dashboard'])->name('dashboard');
        Route::get('/trips/create', [DriverController::class, 'createTrip'])->name('trips.create');
        Route::post('/trips', [DriverController::class, 'storeTrip'])->name('trips.store');
        Route::get('/trips', [DriverController::class, 'trips'])->name('trips');
        Route::post('/trips/{trip}/status', [DriverController::class, 'updateTripStatus'])->name('trips.status');
        Route::get('/bookings', [DriverController::class, 'bookings'])->name('bookings');
        Route::get('/earnings', [DriverController::class, 'earnings'])->name('earnings');
        Route::get('/plan', [DriverController::class, 'plan'])->name('plan');
        Route::post('/plan', [DriverController::class, 'switchPlan'])->name('plan.switch');
        Route::get('/vehicle', [DriverController::class, 'vehicle'])->name('vehicle');
        Route::post('/vehicle', [DriverController::class, 'updateVehicle'])->name('vehicle.update');
    });

    /* Admin */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::get('/drivers', [AdminController::class, 'drivers'])->name('drivers');
        Route::post('/drivers/{user}/approve', [AdminController::class, 'approveDriver'])->name('drivers.approve');
        Route::get('/verifications', [AdminController::class, 'verifications'])->name('verifications');
        Route::post('/verifications/{verification}', [AdminController::class, 'reviewVerification'])->name('verifications.review');
        Route::get('/corridors', [AdminController::class, 'corridors'])->name('corridors');
        Route::post('/corridors', [AdminController::class, 'storeCorridor'])->name('corridors.store');
        Route::post('/corridors/{corridor}', [AdminController::class, 'updateCorridor'])->name('corridors.update');
        Route::delete('/corridors/{corridor}', [AdminController::class, 'deleteCorridor'])->name('corridors.delete');
        Route::get('/trips', [AdminController::class, 'trips'])->name('trips');
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
        Route::post('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
        Route::get('/bookings/export', [AdminController::class, 'exportBookings'])->name('bookings.export');
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
        Route::get('/leads', [AdminController::class, 'leads'])->name('leads');
        Route::post('/leads/{lead}', [AdminController::class, 'updateLead'])->name('leads.update');
        Route::get('/support', [AdminController::class, 'support'])->name('support');
        Route::post('/support/{ticket}', [AdminController::class, 'replySupport'])->name('support.reply');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
});
