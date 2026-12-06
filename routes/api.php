
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\PaymentApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Customer APIs
Route::apiResource('customers', CustomerApiController::class)
    ->names('api.customers');

// Invoice APIs
Route::apiResource('invoices', InvoiceApiController::class)
    ->names('api.invoices');

// Payment APIs
Route::get('/payments', [PaymentApiController::class, 'index'])
    ->name('api.payments.index');

Route::get('/payments/{id}', [PaymentApiController::class, 'show'])
    ->name('api.payments.show');

Route::post('/invoices/{invoiceId}/payments', [PaymentApiController::class, 'store'])
    ->name('api.invoices.payments.store');
