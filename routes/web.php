<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SavingsGoalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Transactions
Route::resource('transactions', TransactionController::class);

// Savings Goals
Route::get('/savings', [SavingsGoalController::class, 'index'])->name('savings.index');
Route::post('/savings', [SavingsGoalController::class, 'store'])->name('savings.store');
Route::post('/savings/{goal}/add-money', [SavingsGoalController::class, 'addMoney'])->name('savings.add-money');
Route::delete('/savings/{goal}', [SavingsGoalController::class, 'destroy'])->name('savings.destroy');
