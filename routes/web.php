<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\PaymentController;

// Redirect root to dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Auth routes
require __DIR__ . '/auth.php';

// All protected routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::resource('customers', CustomerController::class);

    // Vehicles
    Route::resource('vehicles', VehicleController::class);

    // Services
    Route::resource('services', ServiceController::class);

    // Checklist
    Route::get('/services/{service}/checklist/edit', [ChecklistController::class, 'edit'])
         ->name('checklists.edit');
    Route::put('/services/{service}/checklist', [ChecklistController::class, 'update'])
         ->name('checklists.update');

    // Parts
    Route::resource('services.parts', PartController::class)->shallow();

    // Repairs
    Route::resource('services.repairs', RepairController::class)->shallow();

    // Payments
    Route::resource('services.payments', PaymentController::class)->shallow();
});


// ── Add these routes inside your web.php ──

// M-Pesa (protected by auth)
Route::prefix('mpesa')->name('mpesa.')->middleware('auth')->group(function () {
    Route::get('/pay/{service}',         [App\Http\Controllers\MpesaController::class, 'showPaymentForm'])->name('pay');
    Route::post('/initiate/{service}',   [App\Http\Controllers\MpesaController::class, 'initiate'])->name('initiate');
    Route::post('/status',               [App\Http\Controllers\MpesaController::class, 'checkStatus'])->name('status');
});

// Safaricom webhook — NO auth middleware (Safaricom hits this)
Route::post('/mpesa/callback', [App\Http\Controllers\MpesaController::class, 'callback'])
    ->name('mpesa.callback')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// Payments index (all payments)
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
