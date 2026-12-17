<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AccommodationController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Employee\EmpDashboardController;
use App\Http\Controllers\Employee\EmpAccommodationController;
use App\Http\Controllers\Employee\EmpAmenitiesController;
use App\Http\Controllers\Employee\EmpPackagesController;
use App\Http\Controllers\Employee\EmpReservationController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\ReservationController as CustomerReservationController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\RoomController as CustomerRoomController;
use App\Http\Controllers\Customer\AmenityController as CustomerAmenityController;

// Sign in with Google
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::get('/', [CustomerDashboardController::class, 'index'])->name('home');
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->dashboardRoute());
})->middleware('auth')->name('dashboard');

Route::get('/footer', function () {
    return view('footer-preview');
});

Route::middleware(['auth', 'role:admin,employee'])->prefix('employee')->name('employee.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [EmpDashboardController::class, 'index'])
        ->name('dashboard');

    // Accommodations
    Route::get('/accommodations', [EmpAccommodationController::class, 'index'])
        ->name('accommodations.index');
    Route::post('/accommodations', [EmpAccommodationController::class, 'store'])
        ->name('accommodations.store');
    Route::patch('/accommodations/{accommodation}', [EmpAccommodationController::class, 'update'])
        ->name('accommodations.update');
    Route::delete('/accommodations/{accommodation}', [EmpAccommodationController::class, 'destroy'])
        ->name('accommodations.destroy');

    // Packages
    Route::get('/packages', [EmpPackagesController::class, 'index'])
        ->name('packages.index');
    Route::post('/packages', [EmpPackagesController::class, 'store'])
        ->name('packages.store');
    Route::patch('/packages/{package}', [EmpPackagesController::class, 'update'])
        ->name('packages.update');
    Route::delete('/packages/{package}', [EmpPackagesController::class, 'destroy'])
        ->name('packages.destroy');

    // Reservations
    Route::get('/reservations', [EmpReservationController::class, 'index'])
        ->name('reservations.index');
    Route::post('/reservations', [EmpReservationController::class, 'store'])
        ->name('reservations.store');
    Route::patch('/reservations/{reservation}', [EmpReservationController::class, 'update'])
        ->name('reservations.update');
    Route::patch('/reservations/{reservation}/status', [EmpReservationController::class, 'updateStatus'])
        ->name('reservations.updateStatus');
    Route::delete('/reservations/{reservation}', [EmpReservationController::class, 'destroy'])
        ->name('reservations.destroy');

    // Amenities
    Route::get('/amenities', [EmpAmenitiesController::class, 'index'])
        ->name('amenities.index');
    Route::post('/amenities', [EmpAmenitiesController::class, 'store'])
        ->name('amenities.store');
    Route::patch('/amenities/{amenity}', [EmpAmenitiesController::class, 'update'])
        ->name('amenities.update');
    Route::delete('/amenities/{amenity}', [EmpAmenitiesController::class, 'destroy'])
        ->name('amenities.destroy');
});

// Public Policy Pages
Route::view('/general-policy', 'pages.policy')->name('general-policy');
Route::view('/privacy-policy', 'pages.privacypolicy')->name('privacy-policy');


Route::get('/rooms', [CustomerRoomController::class, 'index'])->name('rooms.index');
Route::get('/amenities', [CustomerAmenityController::class, 'index'])->name('amenities.index');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/reservations', [CustomerReservationController::class, 'index'])
        ->name('customer.reservations.index');
    Route::get('/reservation', [CustomerReservationController::class, 'create'])->name('reservation.create');
    Route::post('/reservation', [CustomerReservationController::class, 'store'])->name('reservation.store');
    Route::get('/reservation/confirmed', [CustomerReservationController::class, 'confirmed'])->name('reservation.confirmed');
    Route::post('/reservation/confirm', [CustomerReservationController::class, 'confirm'])->name('reservation.confirm');
    Route::get('/reservation/confirmed/{reservation:reservation_id}', [CustomerReservationController::class, 'receipt'])->name('reservation.receipt');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
        Route::get('/accommodations', [AccommodationController::class, 'index'])
            ->name('accommodations.index');
        Route::post('/accommodations', [AccommodationController::class, 'store'])
            ->name('accommodations.store');
        Route::delete('/accommodations/{accommodation}', [AccommodationController::class, 'destroy'])
            ->name('accommodations.destroy');
        Route::patch('/accommodations/{accommodation}', [AccommodationController::class, 'update'])
            ->name('accommodations.update');
        Route::get('/amenities', [AmenityController::class, 'index'])
            ->name('amenities.index');
        Route::post('/amenities', [AmenityController::class, 'store'])
            ->name('amenities.store');
        Route::delete('/amenities/{amenity}', [AmenityController::class, 'destroy'])
            ->name('amenities.destroy');
        Route::patch('/amenities/{amenity}', [AmenityController::class, 'update'])
            ->name('amenities.update');
        Route::get('/packages', [PackageController::class, 'index'])
            ->name('packages.index');
        Route::post('/packages', [PackageController::class, 'store'])
            ->name('packages.store');
        Route::delete('/packages/{package}', [PackageController::class, 'destroy'])
            ->name('packages.destroy');
        Route::patch('/packages/{package}', [PackageController::class, 'update'])
            ->name('packages.update');
        Route::get('/reservations', [ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
            ->name('reservations.update-status');
        Route::post('/reservations', [ReservationController::class, 'store'])
            ->name('reservations.store');
        Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])
            ->name('reservations.destroy');
        Route::patch('/reservations/{reservation}', [ReservationController::class, 'update'])
            ->name('reservations.update');
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');
        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
            ->name('users.update-status');
        Route::patch('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');
        Route::get('/logs', [LogController::class, 'index'])
            ->name('logs.index');
        Route::patch('/logs/{log}', [LogController::class, 'update'])
            ->name('logs.update');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
});