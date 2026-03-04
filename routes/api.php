<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClickController;
use App\Http\Controllers\Api\PaymeController;
use Illuminate\Support\Facades\Route;

// ── Auth ─────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// ── Payment webhooks (no CSRF, IP-filtered by server config) ─────────

// Click Merchant API v2
Route::prefix('payments/click')->name('api.payments.click.')->group(function () {
    Route::post('/prepare', [ClickController::class, 'prepare'])->name('prepare');
    Route::post('/complete', [ClickController::class, 'complete'])->name('complete');
});

// Payme Business API (JSON-RPC 2.0)
Route::post('/payments/payme', [PaymeController::class, 'handle'])->name('api.payments.payme');
