<?php

use App\Http\Controllers\FeeManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/fee-dashboard', [FeeManagementController::class, 'index'])->name('fee.dashboard');
Route::post('/fee/payment', [FeeManagementController::class, 'collectFee'])->name('fee.payment');
Route::post('/student/store', [FeeManagementController::class, 'storeStudent'])->name('student.store');

Route::get('/', function () {
    return redirect('/fee-dashboard');
});