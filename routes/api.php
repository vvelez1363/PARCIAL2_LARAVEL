<?php

use Illuminate\Http\Request;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::apiResource('phones', PhoneController::class);
// Route::get('categories/active-with-phones', [CategoryController::class, 'activeWithPhones']);
//Route::apiResource('categories', CategoryController::class);
