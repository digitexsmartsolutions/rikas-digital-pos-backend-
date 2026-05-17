<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\SaleController;
use App\Http\Controllers\Api\V1\InventoryController;
use App\Http\Controllers\Api\V1\ExpenseController;
use App\Http\Controllers\Api\V1\PurchaseController;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/auth/login', [LoginController::class, 'store']);
    Route::post('/auth/password-reset', [LoginController::class, 'resetPassword']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', [LogoutController::class, 'store']);
        Route::get('/auth/user', function (Request $request) {
            return response()->json([
                'success' => true,
                'data' => $request->user()->load('roles'),
            ]);
        });

        // Products
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{id}', [ProductController::class, 'show']);
        Route::get('/products/search/{barcode}', [ProductController::class, 'searchByBarcode']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);

        // Sales
        Route::get('/sales', [SaleController::class, 'index']);
        Route::get('/sales/{id}', [SaleController::class, 'show']);
        Route::post('/sales', [SaleController::class, 'store']);
        Route::post('/sales/{id}/refund', [SaleController::class, 'refund']);
        Route::post('/sales/{id}/print', [SaleController::class, 'print']);

        // Purchases
        Route::get('/purchases', [PurchaseController::class, 'index']);
        Route::get('/purchases/{id}', [PurchaseController::class, 'show']);
        Route::post('/purchases', [PurchaseController::class, 'store']);

        // Inventory
        Route::get('/inventory', [InventoryController::class, 'index']);
        Route::post('/inventory/sync', [InventoryController::class, 'sync']);

        // Expenses
        Route::get('/expenses', [ExpenseController::class, 'index']);
        Route::post('/expenses', [ExpenseController::class, 'store']);
    });
});
