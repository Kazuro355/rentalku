<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProviderApplicationController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReviewController;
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
    Route::post('/rentals/{rental}/payment', [RentalController::class, 'uploadPayment'])
        ->name('rentals.payment');
    Route::post('/rentals/{id}/return-proof', [RentalController::class, 'uploadReturnProof'])
        ->name('rentals.return-proof');

    Route::post('/items/{itemId}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');

    Route::get('/provider/apply', [ProviderApplicationController::class, 'create'])->name('provider.apply');
    Route::post('/provider/apply', [ProviderApplicationController::class, 'store'])->name('provider.apply.store');
});

Route::prefix('provider')->name('provider.')->middleware(['auth', 'provider'])->group(function () {
    Route::get('/dashboard', [ProviderController::class, 'dashboard'])->name('dashboard');
    Route::get('/items/create', [ProviderController::class, 'createItem'])->name('items.create');
    Route::post('/items', [ProviderController::class, 'storeItem'])->name('items.store');
    Route::get('/items/{id}/edit', [ProviderController::class, 'editItem'])->name('items.edit');
    Route::put('/items/{id}', [ProviderController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}', [ProviderController::class, 'destroyItem'])->name('items.destroy');
    Route::post('/rentals/{id}/approve', [ProviderController::class, 'approveRental'])->name('rentals.approve');
    Route::post('/rentals/{id}/reject', [ProviderController::class, 'rejectRental'])->name('rentals.reject');
    Route::post('/rentals/{id}/delivery', [ProviderController::class, 'setDelivery'])->name('rentals.delivery');
    Route::post('/rentals/{id}/confirm-return', [ProviderController::class, 'confirmReturn'])->name('rentals.confirm-return');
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
    Route::post('/items/{id}/approve', [AdminController::class, 'approveItem'])->name('items.approve');
    Route::post('/items/{id}/reject', [AdminController::class, 'rejectItem'])->name('items.reject');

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
    Route::get('/provider-payouts', [AdminController::class, 'providerPayouts'])->name('provider-payouts');
    Route::post('/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/payments/{id}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');

    // Reviews
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/provider-applications', [AdminController::class, 'providerApplications'])->name('provider-applications');
    Route::post('/provider-applications/{id}/approve', [AdminController::class, 'approveProviderApplication'])->name('provider-applications.approve');
    Route::post('/provider-applications/{id}/reject', [AdminController::class, 'rejectProviderApplication'])->name('provider-applications.reject');
});
