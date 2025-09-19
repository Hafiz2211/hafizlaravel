<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Welcome page (default Laravel page) - shows register/login links
Route::get('/', function () {
    return view('welcome');
});

// Admin routes group (protected with authentication)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    // Admin dashboard - THIS IS WHERE USERS GO AFTER LOGIN
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard'); // This creates: admin.dashboard
    
    // Products resource (CRUD operations)
    Route::resource('products', ProductController::class);
});

// TEMPORARY FIX: Create the 'dashboard' route that Laravel's auth expects
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard')->middleware(['auth', 'verified']);

// Laravel's default authentication dashboard (optional)
Route::get('/app-dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('app.dashboard');

// Profile routes (from Laravel Breeze/Jetstream)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authentication routes (register, login, password reset, etc.)
require __DIR__.'/auth.php';