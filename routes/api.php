<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\LoanController;
use App\Http\Controllers\Api\v1\RepaymentController;
use App\Http\Controllers\Api\v1\Admin\LoanController as AdminLoanController;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);

        // Customer Loan endpoints
        Route::get('/loans', [LoanController::class, 'index']);
        Route::post('/loans', [LoanController::class, 'store']);
        Route::get('/loans/{loan}', [LoanController::class, 'show']);

        // Customer Repayments endpoints
        Route::get('/loans/{loan}/repayments', [RepaymentController::class, 'index']);
        Route::post('/loans/{loan}/repayments', [RepaymentController::class, 'store']);

        // Admin endpoints (Protected by admin middleware)
        Route::middleware('admin')->prefix('admin')->name('api.admin.')->group(function () {
            Route::get('/loans', [AdminLoanController::class, 'index'])->name('loans.index');
            Route::patch('/loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
            Route::patch('/loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
        });
    });
});
