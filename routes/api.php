<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiPassportController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// crud Api
Route::apiResource('students', StudentController::class);


// Auth sanctum Api
// Route::post('register', [ApiAuthController::class, 'register']);
// Route::post('login', [ApiAuthController::class, 'login']);

// Route::group(['middleware' => ['auth:sanctum']], function () {
//     Route::get('profile', [ApiAuthController::class, 'profile']);
//     Route::get('logout', [ApiAuthController::class, 'logout']);
// });



/// Auth Passport

Route::post('register',[ApiPassportController::class, 'register']);
Route::post('login',[ApiPassportController::class, 'login']);


Route::group(['middleware' => ['auth:api']], function () {
    Route::get('profile', [ApiPassportController::class, 'profile']);
    Route::get('refreshToken', [ApiPassportController::class, 'refreshToken']);
    Route::get('logout', [ApiPassportController::class, 'logout']);
});
