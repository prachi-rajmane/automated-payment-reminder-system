<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReminderController;

Route::get('/', function () {
    return redirect()->route('invoices.index');
});

// Customer CRUD routes
Route::resource('customers', CustomerController::class);

// Invoice CRUD routes
Route::resource('invoices', InvoiceController::class);

// Payment routes
Route::get('/invoices/{invoice}/payments/create', [PaymentController::class, 'create'])
    ->name('payments.create');

Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])
    ->name('payments.store');

// Reminder routes
Route::get('/reminders', [ReminderController::class, 'index'])
    ->name('reminders.index');

Route::put('/reminders/{id}', [ReminderController::class, 'update'])
    ->name('reminders.update');

Route::post('/reminders/trigger', [ReminderController::class, 'trigger'])
    ->name('reminders.trigger');