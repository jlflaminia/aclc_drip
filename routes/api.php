<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\BillingPeriodController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReminderController;
use App\Http\Controllers\Api\StudentBalanceController;
use App\Http\Controllers\Api\UploadController;

Route::prefix('v1')->group(function () {
    // Students CRUD + search
    Route::get('/students', [StudentController::class, 'index']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{student}', [StudentController::class, 'show']);
    Route::put('/students/{student}', [StudentController::class, 'update']);
    Route::delete('/students/{student}', [StudentController::class, 'destroy']);

    // Billing periods
    Route::get('/billing-periods', [BillingPeriodController::class, 'index']);
    Route::post('/billing-periods', [BillingPeriodController::class, 'store']);
    Route::get('/billing-periods/{billingPeriod}', [BillingPeriodController::class, 'show']);
    Route::put('/billing-periods/{billingPeriod}', [BillingPeriodController::class, 'update']);
    Route::delete('/billing-periods/{billingPeriod}', [BillingPeriodController::class, 'destroy']);

    // Payments per student and period
    Route::get('/students/{student}/payments', [PaymentController::class, 'index']);
    Route::post('/students/{student}/payments', [PaymentController::class, 'store']);

    // Reminders per student and period
    Route::get('/students/{student}/reminders', [ReminderController::class, 'index']);
    Route::post('/students/{student}/reminders', [ReminderController::class, 'store']);

    // Masterlist with per-period balances for a semester
    Route::get('/masterlist', [StudentBalanceController::class, 'masterlist']);

    // Upload students via CSV
    Route::post('/upload/students', [UploadController::class, 'studentsCsv']);
});
