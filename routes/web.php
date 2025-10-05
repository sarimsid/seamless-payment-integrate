<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [PaymentController::class,'paymentpage'])->name('payment.page');
Route::post('/create-payment', [PaymentController::class,'createTransaction'])->name('transaction.process');
Route::get('/transaction/{token}', [PaymentController::class, 'showTransaction']);
Route::get('/check-status/{token}', [PaymentController::class, 'checkStatus']);