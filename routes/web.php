<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminAdoptionController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AboutController;
use App\Livewire\Admin\UserTable;
use App\Http\Controllers\PetsController;
use App\Livewire\Home;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\Pets;

// Public routes - accessible without authentication
Route::get('/', Home::class)->name('home');
Route::get('/home', function () {
    return redirect()->route('home');
})->name('home.redirect');
Route::get('/pets', Pets::class)->name('pets.index');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Guest routes - only accessible when not authenticated
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Authentication required routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Adoption functionality - requires authentication
    Route::prefix('adoption')->name('adoption.')->group(function () {
        Route::get('/{pet}', [AdoptionController::class, 'show'])->name('show');
        Route::post('/{pet}', [AdoptionController::class, 'store'])->name('store');
        Route::get('/', [AdoptionController::class, 'index'])->name('index');
    });
});

// Admin routes - requires authentication and admin role
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/adoption-data', [AdminDashboardController::class, 'getAdoptionData'])->name('dashboard.adoption-data');
    Route::get('/users', [App\Http\Controllers\Admin\AdminDashboardController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroy'])->name('users.destroy');
    Route::get('/pets', [AdminDashboardController::class, 'pets'])->name('pets');
    
    // Adoption management routes
    Route::get('/adoptions', [AdminAdoptionController::class, 'index'])->name('adoptions');
    Route::get('/adoptions/{request}', [AdminAdoptionController::class, 'show'])->name('adoptions.show');
    Route::post('/adoptions/{request}/approve', [AdminAdoptionController::class, 'approve'])->name('adoptions.approve');
    Route::post('/adoptions/{request}/decline', [AdminAdoptionController::class, 'decline'])->name('adoptions.decline');
});
