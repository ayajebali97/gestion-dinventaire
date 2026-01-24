<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\StockMovementController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes d'authentification (publiques)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Routes protégées par authentification Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::prefix('auth')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Categories (CRUD complet)
    Route::apiResource('categories', CategoryController::class);

    // Products (CRUD complet + actions spéciales)
    Route::apiResource('products', ProductController::class);
    Route::get('products/low-stock', [ProductController::class, 'lowStock']);
    Route::post('products/{product}/attach-suppliers', [ProductController::class, 'attachSuppliers']);

    // Suppliers (CRUD complet)
    Route::apiResource('suppliers', SupplierController::class);

    // Stock Movements (Enregistrement + historique)
    Route::apiResource('stock-movements', StockMovementController::class, ['only' => ['index', 'store', 'show']]);
    Route::post('stock-movements/add', [StockMovementController::class, 'add']);
    Route::post('stock-movements/remove', [StockMovementController::class, 'remove']);
    Route::get('stock-movements/product/{product}', [StockMovementController::class, 'productHistory']);
    
    // Reports
    Route::get('reports/low-stock', [StockMovementController::class, 'lowStockReport']);
    Route::get('reports/stock-by-category', [StockMovementController::class, 'stockByCategory']);
    Route::get('reports/inventory-value', [StockMovementController::class, 'inventoryValue']);
    Route::get('reports/movement-summary', [StockMovementController::class, 'movementSummary']);
});
