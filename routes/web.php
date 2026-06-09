<?php

use App\Http\Controllers\Admin\LoanManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [LoanManagementController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/loans', [LoanManagementController::class, 'index'])
            ->name('loans.index');

        Route::get('/loans/{loan}', [LoanManagementController::class, 'show'])
            ->name('loans.show');

        Route::get('/customers/{user}', [LoanManagementController::class, 'customerProfile'])
            ->name('customers.show');

        Route::patch('/loans/{loan}/approve', [LoanManagementController::class, 'approve'])
            ->name('loans.approve');

        Route::patch('/loans/{loan}/reject', [LoanManagementController::class, 'reject'])
            ->name('loans.reject');

        Route::get('/repayments', function () {
            return view('admin.repayments.index');
        })->name('repayments.index');
    });

require __DIR__ . '/settings.php';
require __DIR__ . '/user.php';
