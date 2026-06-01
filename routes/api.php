<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\IsSuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::apiResource('/products', ProductController::class);


Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/loginadmin', [AuthController::class, 'loginAdmin']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::group(['middleware' => 'auth:api'], function () {
    Route::apiResource('/products', ProductController::class);
});
Route::group(['middleware' => 'auth:api'], function () {
    Route::apiResource('/products', ProductController::class);
});

Route::middleware('auth:api')->post('/user/logout', [AuthController::class, 'logout']);

Route::middleware('auth:admin')->post('/admin/logout', [AuthController::class, 'logout']);
