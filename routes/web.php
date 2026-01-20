<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes (provided by Laravel Breeze)
require __DIR__.'/auth.php';

// Equipment routes
Route::resource('equipments', EquipmentController::class)->only(['index', 'show']);

// Rental routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::resource('rentals', RentalController::class)->only(['index', 'show']);
    Route::get('/rentals/create/{equipment}', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals/{rental}/payment', [RentalController::class, 'payment'])->name('rentals.payment');
    Route::post('/rentals/{rental}/payment', [RentalController::class, 'processPayment'])->name('rentals.process_payment');
    Route::post('/rentals/payment/callback', [RentalController::class, 'paymentCallback'])->name('rentals.payment_callback');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Equipment management
    Route::resource('equipments', EquipmentController::class)->names('equipments');
    
    // Category management
    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('categories.index');
    Route::get('/categories/create', [AdminController::class, 'categoriesCreate'])->name('categories.create');
    Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'categoriesEdit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'categoriesUpdate'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'categoriesDestroy'])->name('categories.destroy');
    
    // Rental management
    Route::get('/rentals', [RentalController::class, 'adminIndex'])->name('rentals.index');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->name('rentals.show');
    Route::post('/rentals/{rental}/status', [RentalController::class, 'updateStatus'])->name('rentals.update_status');
    Route::post('/rentals/{rental}/fine-payment', [RentalController::class, 'processFinePayment'])->name('rentals.process_fine_payment');
    
    // User management
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/{user}', [AdminController::class, 'usersShow'])->name('users.show');
    Route::post('/users/{user}/verify-ktp', [AdminController::class, 'verifyKtp'])->name('users.verify_ktp');
    Route::post('/users/{user}/reject-ktp', [AdminController::class, 'rejectKtp'])->name('users.reject_ktp');
});