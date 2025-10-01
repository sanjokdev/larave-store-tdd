<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products/{id}', [\App\Http\Controllers\ProductsController::class, 'show']);
Route::get('/products', [\App\Http\Controllers\ProductsController::class, 'index']);

Route::get('/cart', [\App\Http\Controllers\CartController::class,'index']);
Route::put('/cart/{product}', [\App\Http\Controllers\CartController::class,'update']);
Route::post('/cart/addEmail', [\App\Http\Controllers\CartController::class,'addEmail']);

Route::post('/orders',[\App\Http\Controllers\OrdersController::class,'store']);
Route::post('/create-order',[\App\Http\Controllers\OrdersController::class,'createOrder']);
Route::post('/orders/payCartItems',[\App\Http\Controllers\OrdersController::class,'payCartItems']);
Route::get('/orders/{order}', [\App\Http\Controllers\OrdersController::class, 'show']);


Route::post('/checkoutPay', [\App\Http\Controllers\CheckoutController::class, 'checkoutPay']);
Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'checkout']);
Route::get('/checkout/return', [\App\Http\Controllers\CheckoutController::class, 'checkoutReturn'])->name('checkout.return');
Route::post('/checkout/session', [\App\Http\Controllers\CheckoutController::class, 'createSession']);

Route::get('/testing',[\App\Http\Controllers\ExampleController::class,'test']);
Route::match(['GET','POST'],'/examplereturn',[\App\Http\Controllers\ExampleController::class,'examplereturn'])->name('example.return');
Route::match(['GET','POST'],'/stripe-paymentintent',[\App\Http\Controllers\ExampleController::class,'paymentIntentTest']);
Route::get('/test-checkout',[\App\Http\Controllers\ExampleController::class,'testform']);
Route::get('/getPaymentIntent',[\App\Http\Controllers\ExampleController::class,'getPaymentIntent']);
