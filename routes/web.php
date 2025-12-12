<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/checkout/{product}', [ProductController::class, 'checkout'])->name('products.checkout');

Route::post('/pay', [PaymentController::class, 'pay'])->name('payment.pay');
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('payment.callback');

Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');

