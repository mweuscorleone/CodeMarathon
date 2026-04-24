<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/store', [AuthController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::put('/password/reset', [AuthController::class, 'passwordReset']);
Route::delete('/delete/{id}', [AuthController::class, 'destroy']);
Route::middleware('auth:sanctum')->post('/create/product', [ProductController::class, 'createProduct']);