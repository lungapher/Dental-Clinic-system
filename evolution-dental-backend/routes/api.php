<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\ReportsController;

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/mpesa/stk-push', [MpesaController::class, 'stkPush']);
    Route::get('/reports/daily', [ReportsController::class, 'daily']);
});

Route::post('/mpesa/callback', [MpesaController::class, 'callback']);