<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('rice', RiceController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::get('orders/{order}/pay', [PaymentController::class, 'create'])->name('payments.for-order');
    Route::post('orders/{order}/pay', [PaymentController::class, 'store'])->name('payments.store-for-order');
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/home', function () {
        return view('home');
    })->name('home');
});

require __DIR__.'/auth.php';
