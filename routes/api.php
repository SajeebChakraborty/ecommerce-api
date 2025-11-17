<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\OrderController;

Route::middleware('throttle:api')->prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class,'register']);
    Route::post('auth/login', [AuthController::class,'login']);
    Route::post('auth/refresh', [AuthController::class,'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('auth/me', [AuthController::class,'me']);
        Route::post('auth/logout', [AuthController::class,'logout']);

        Route::apiResource('products', ProductController::class);
        Route::post('orders', [OrderController::class,'store']);
        Route::get('orders/{id}', [OrderController::class,'show']);
        Route::post('orders/{id}/confirm', [OrderController::class,'confirm']);
        Route::post('orders/{id}/cancel', [OrderController::class,'cancel']);
        Route::get('/invoice/pdf/{id}', [InvoiceController::class, 'exportPdf']);
    });
});
