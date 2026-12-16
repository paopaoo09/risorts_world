<?php

// use App\Http\Controllers\Auth\GoogleController;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;

// // Sign in with Google
// Route::middleware('guest')->group(function () {
//     Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
//     Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
// });

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/footer', function () {
//     return view('footer-preview');
// });

// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
    
// ])->group(function () {
//     Route::get('/dashboard', function (Request $request) {
//         return redirect()->route($request->user()->dashboardRoute());
//     })->name('dashboard');

//     Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
//         Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
//     });

//     Route::middleware('role:admin,employee')->prefix('employee')->name('employee.')->group(function () {
//         Route::view('/dashboard', 'employee.dashboard')->name('dashboard');
//     });

//     Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
//         Route::view('/dashboard', 'customer.dashboard')->name('dashboard');
//     });
// });


use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Employee\DashboardController;
use App\Http\Controllers\Employee\AccommodationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Sign in with Google
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/footer', function () {
    return view('footer-preview');
});

// TEMPORARY: Open route to view Employee Dashboard without login
// Delete this once login is working and uncomment the route inside the middleware below
Route::get('/employee/dashboard', [DashboardController::class, 'index'])
    ->name('employee.dashboard');

Route::get('/employee/accommodations', [AccommodationController::class, 'index'])
    ->name('employee.accommodations.index');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRoute());
    })->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    });

    Route::middleware('role:admin,employee')->prefix('employee')->name('employee.')->group(function () {
        // Uncomment this once login is ready:
        // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::view('/dashboard', 'customer.dashboard')->name('dashboard');
    });
});