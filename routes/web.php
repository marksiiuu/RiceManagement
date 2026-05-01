<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiceItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rice Menu Management
    // Only Admin can create, edit, update, delete
    Route::middleware('admin')->group(function () {
        Route::resource('rice', RiceItemController::class)->except(['index', 'show']);
        
        // Admin only payment processing
        Route::get('/payments/{order}/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments/{order}', [PaymentController::class, 'store'])->name('payments.store');
        Route::patch('/payments/{payment}/mark-unpaid', [PaymentController::class, 'markUnpaid'])->name('payments.markUnpaid');
    });

    // Both can see the list
    Route::get('/rice', [RiceItemController::class, 'index'])->name('rice.index');

    // Order Management
    // Customers can create, Admins can view all
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // Payment History (Both see their own, Admin sees all)
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
