<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ExpenseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (no authentication required)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum token required)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Expenses — CRUD
    Route::get('/expenses',        [ExpenseController::class, 'index']);
    Route::post('/expenses',       [ExpenseController::class, 'store']);
    Route::put('/expenses/{id}',   [ExpenseController::class, 'update']);
    Route::delete('/expenses/{id}',[ExpenseController::class, 'destroy']);

    // Analytics
    Route::get('/monthly-total', [ExpenseController::class, 'monthlyTotal']);
});