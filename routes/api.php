<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\RefundController;
use App\Http\Controllers\API\WalletController;
use App\Http\Controllers\Api\SettlementController;

// Auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'active.user', 'throttle:60,1'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    // Orders
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);

    // Wallets
    Route::prefix('wallets')->group(function () {
        Route::get('/', [
            WalletController::class,
            'getAuthUserWallet'
        ]);

        Route::get('/transactions', [
            WalletController::class,
            'getAuthUserTransactions'
        ]);

        Route::get('/{user}', [
            WalletController::class,
            'show'
        ])->middleware('role:admin');
    });

    // Settlements
    Route::prefix('settlements')->group(function () {
        Route::get('/', [
            SettlementController::class,
            'index'
        ])->middleware('role:admin');

        Route::get('/user', [
            SettlementController::class,
            'getUserSettlements'
        ]);

        Route::post('/process', [
            SettlementController::class,
            'processSettlement'
        ])->middleware('role:admin');
    });

    // Refunds
    Route::apiResource('refunds', RefundController::class)->only(['index','show','store']);
});