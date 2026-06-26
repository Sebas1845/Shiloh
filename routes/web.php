<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\CustomerAuthController;
use Inertia\Inertia;
use App\Http\Controllers\Geo\CustomerAddressGeoController;
use App\Http\Controllers\MapboxController;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

// Login
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.attempt');

// Registro
Route::prefix('register')->name('register.')->group(function () {
    Route::get('/', [CustomerAuthController::class, 'showRegisterEmail'])->name('email');
    Route::get('/verify-email', [CustomerAuthController::class, 'showVerifyEmail'])->name('verify-email');
    Route::get('/identity', [CustomerAuthController::class, 'showIdentity'])->name('identity');
    Route::get('/address', [CustomerAuthController::class, 'showAddress'])->name('address');
    Route::get('/phone', [CustomerAuthController::class, 'showPhone'])->name('phone');
    Route::get('/phone-verify', [CustomerAuthController::class, 'showPhoneVerify'])->name('phone-verify');
    Route::get('/password', [CustomerAuthController::class, 'showPassword'])->name('password');

    Route::post('/send-email-otp', [CustomerAuthController::class, 'sendRegisterEmailOtp'])->name('send-email-otp');
    Route::post('/verify-email-otp', [CustomerAuthController::class, 'verifyRegisterEmailOtp'])->name('verify-email-otp.post');
    Route::post('/identity', [CustomerAuthController::class, 'saveIdentity'])->name('identity.store');
    Route::post('/address', [CustomerAuthController::class, 'saveAddress'])->name('address.store');
    Route::post('/phone', [CustomerAuthController::class, 'savePhone'])->name('phone.store');
    Route::post('/phone-verify', [CustomerAuthController::class, 'verifyPhoneOtp'])->name('phone-verify.post');
    Route::post('/password', [CustomerAuthController::class, 'savePassword'])->name('password.store');
    Route::post('/finalize', [CustomerAuthController::class, 'finalizeRegistration'])->name('finalize');
});

// Logout cliente
Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth:customer')
    ->name('customer.logout');

Route::middleware('auth:customer')->group(function () {
    Route::get('/account', function () {
        return Inertia::render('Account');
    })->name('account');

    Route::get('/orders', function () {
        return Inertia::render('Orders');
    })->name('orders');

    Route::get('/addresses', function () {
        return Inertia::render('Addresses');
    })->name('addresses');
});
Route::prefix('geo')->name('geo.')->group(function () {
    Route::post('/validate-address', [CustomerAddressGeoController::class, 'validateAddress'])
        ->name('validate-address');

    Route::post('/reverse-geocode', [CustomerAddressGeoController::class, 'reverseGeocode'])
        ->name('reverse-geocode');

    Route::get('/coverage-zones', [CustomerAddressGeoController::class, 'coverageZones'])
        ->name('coverage-zones');
});
Route::middleware(['auth'])->prefix('mapbox')->name('mapbox.')->group(function () {
    Route::get('/search-address', [MapboxController::class, 'searchAddress'])
        ->name('search-address');

    Route::get('/reverse-geocode', [MapboxController::class, 'reverseGeocode'])
        ->name('reverse-geocode');
});
