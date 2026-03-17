<?php

use Illuminate\Support\Facades\Route;

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');
});

// Logout
Route::post('/logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard (all authenticated users)
    Route::get('/dashboard', \App\Livewire\Dashboard\Index::class)->name('dashboard');

    // Profile (all authenticated users)
    Route::get('/profile', \App\Livewire\Profile::class)->name('profile');

    // User Management (admin & operator)
    Route::get('/users', \App\Livewire\UserManagement\Index::class)
        ->middleware('role:admin,operator')
        ->name('users.index');

    // Admin only routes
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/roles', \App\Livewire\Admin\RoleManagement::class)->name('roles');
    });
});
