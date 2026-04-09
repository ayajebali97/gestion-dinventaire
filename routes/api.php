<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\StockMovementController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::apiResource('categories', CategoryController::class);

    // Routes spécifiques avant apiResource pour éviter que {product} capture "low-stock"
    Route::get('products/low-stock', [ProductController::class, 'lowStock']);
    Route::apiResource('products', ProductController::class);

    Route::apiResource('suppliers', SupplierController::class);

    Route::post('stock-movements/add', [StockMovementController::class, 'add']);
    Route::post('stock-movements/remove', [StockMovementController::class, 'remove']);
    Route::get('stock-movements/product/{product}', [StockMovementController::class, 'productHistory']);
    Route::apiResource('stock-movements', StockMovementController::class, ['only' => ['index', 'store', 'show']]);

    Route::get('reports/low-stock', [StockMovementController::class, 'lowStockReport']);
    Route::get('reports/stock-by-category', [StockMovementController::class, 'stockByCategory']);
    Route::get('reports/inventory-value', [StockMovementController::class, 'inventoryValue']);
    Route::get('reports/movement-summary', [StockMovementController::class, 'movementSummary']);
});
