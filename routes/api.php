<?php

use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IngredientCategoryController;

Route::prefix('v1')->group(function () {

    // API publik (hanya membaca data kurs)
    Route::get('currency', [CurrencyController::class, 'index']);

    // API operasional yang wajib login
    Route::middleware('auth:sanctum')->group(function () {

        Route::apiResource('suppliers', SupplierController::class);
        Route::apiResource('ingredients', IngredientController::class);
        Route::get('ingredient-categories', [IngredientCategoryController::class, 'index']);
        Route::post('ingredient-categories', [IngredientCategoryController::class, 'store']);
        Route::apiResource('purchases', PurchaseController::class);
        Route::apiResource('expenses', ExpenseController::class);
    
    });



});