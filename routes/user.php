<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\RepaymentController;
use App\Http\Controllers\UserDashboardController;

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'dashboard'])
        ->name('dashboard');
    Route::get('/loans', [LoanController::class, 'index'])
        ->name('loans.index');

    Route::get('/loans/create', [LoanController::class, 'create'])
        ->name('loans.create');

    Route::post('/loans', [LoanController::class, 'store'])
        ->name('loans.store');

    Route::get('/loans/{loan}', [LoanController::class, 'show'])
        ->name('loans.show');
    Route::get(
        '/loans/{loan}/repayments',
        [RepaymentController::class, 'index']
    )->name('repayments.index');

    Route::post(
        '/loans/{loan}/repayments',
        [RepaymentController::class, 'store']
    )->name('repayments.store');
});