<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\UserController;
use App\Http\Controllers\Api\v1\FoodController;
use App\Http\Controllers\Api\v1\TaxRateController;
use App\Http\Controllers\Api\v1\FoodItemsController;
use App\Http\Controllers\Api\v1\AuthController;



//public API route to check if the API is working
Route::get('/', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [AuthController::class, 'authenticate'] );


// Protected routes


//user profile routes
Route::middleware('auth:sanctum')->prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'show']);    // Get my profile
    Route::put('/', [UserController::class, 'update']);  // Update my profile
    Route::delete('/', [UserController::class, 'destroy']); // Delete my account
});

//food category routes
Route::middleware('auth:sanctum')->prefix('food-categories')->group(function () {
    Route::post('/',[FoodController::class,'addCategory']);
    Route::put('/', [FoodController::class, 'editCategory']);  //update category
    Route::delete('/', [FoodController::class, 'deleteCategory']); // Delete category
    Route::get('/', [FoodController::class, 'showCategory']); // Show category

});

//tax rate routes
Route::middleware('auth:sanctum')->prefix('tax-rates')->group(function () {
    Route::post('/', [TaxRateController::class, 'create']);
    Route::get('/', [TaxRateController::class, 'show']);
    Route::put('/', [TaxRateController::class, 'edit']);
    Route::delete('/', [TaxRateController::class, 'destroy']);
});

//food items routes
Route::middleware('auth:sanctum')->prefix('food-items')->group(function () {
    Route::post('/', [FoodItemsController::class, 'create']);
    Route::get('/', [FoodItemsController::class, 'show']);
    Route::put('/', [FoodItemsController::class, 'edit']);
    Route::delete('/', [FoodItemsController::class, 'destroy']);
});
