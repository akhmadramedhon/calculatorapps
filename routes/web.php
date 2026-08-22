<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;


Route::get('/', [CalculatorController::class, 'index'])->name('calculator');
Route::get('/dashboard', [CalculatorController::class, 'dashboard'])->name('dashboard');
// Route::get('/history', [CalculatorController::class, 'history'])->name('history');


Route::post('/api/calculate', [CalculatorController::class, 'calculate']);
Route::post('/api/save-activity', [CalculatorController::class, 'saveActivity']);
Route::get('/api/dashboard-data', [CalculatorController::class, 'dashboardData']);
Route::get('/api/history-data', [CalculatorController::class, 'historyData']);