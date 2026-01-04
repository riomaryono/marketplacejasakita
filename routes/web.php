<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Form registrasi
Route::get('/register', [RegisterController::class, 'create'])->name('register');
// Proses registrasi
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

/*
|--------------------------------------------------------------------------
| FORGOT PASSWORD (VIEW ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

/*
|--------------------------------------------------------------------------
| DASHBOARD (ROLE BASED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Redirect /dashboard sesuai role
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        switch ($role) {
            case 'freelancer':
                return redirect()->route('freelancer.dashboard');
            case 'client':
                return redirect()->route('client.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            default:
                abort(403);
        }
    })->name('dashboard');

    // Dashboard Freelancer
    Route::get('/freelancer/dashboard', function () {
        abort_if(auth()->user()->role !== 'freelancer', 403);
        return view('dashboard.freelancer');
    })->name('freelancer.dashboard');

    // Dashboard Client
    Route::get('/client/dashboard', function () {
        abort_if(auth()->user()->role !== 'client', 403);
        return view('dashboard.client');
    })->name('client.dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        abort_if(auth()->user()->role !== 'admin', 403);
        return view('dashboard.admin'); // pastikan view ini ada
    })->name('admin.dashboard');
});
