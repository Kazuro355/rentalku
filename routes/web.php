<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

// ─── Public routes ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/items/{id}', [HomeController::class, 'itemDetail'])->name('items.show');

// ─── Auth routes ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── User routes ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/{id}', [RentalController::class, 'show'])->name('rentals.show');
    Route::get('/items/{itemId}/rent', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/items/{itemId}/rent', [RentalController::class, 'store'])->name('rentals.store');
    Route::post('/rentals/{id}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
    Route::post('/rentals/{id}/payment', [RentalController::class, 'uploadPayment'])->name('rentals.payment');
});

// ─── Admin routes ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Items
    Route::get('/items', [AdminController::class, 'items'])->name('items');
    Route::get('/items/create', [AdminController::class, 'createItem'])->name('items.create');
    Route::post('/items', [AdminController::class, 'storeItem'])->name('items.store');
    Route::get('/items/{id}/edit', [AdminController::class, 'editItem'])->name('items.edit');
    Route::put('/items/{id}', [AdminController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}', [AdminController::class, 'destroyItem'])->name('items.destroy');

    // Categories
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Rentals
    Route::get('/rentals', [AdminController::class, 'rentals'])->name('rentals');
    Route::get('/rentals/{id}', [AdminController::class, 'rentalDetail'])->name('rentals.detail');
    Route::post('/rentals/{id}/approve', [AdminController::class, 'approveRental'])->name('rentals.approve');
    Route::post('/rentals/{id}/reject', [AdminController::class, 'rejectRental'])->name('rentals.reject');
    Route::post('/rentals/{id}/active', [AdminController::class, 'setActive'])->name('rentals.active');
    Route::post('/rentals/{id}/returned', [AdminController::class, 'setReturned'])->name('rentals.returned');

    // Payments
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::post('/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/payments/{id}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
