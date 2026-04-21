<?php

use App\Http\Controllers\User\AdCategoryController;
use App\Http\Controllers\User\AnimalCategoryController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\CountryController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function(){
    Route::post('register', [AuthController::class, 'register']);
    Route::post('send_otp', [AuthController::class, 'send_otp']);
    Route::post('verify_otp', [AuthController::class, 'verify_otp']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('request_reset_password', [AuthController::class, 'request_reset_password']);
    Route::post('reset_password', [AuthController::class, 'reset_password']);
});

Route::group(['prefix' => 'settings'], function(){
    Route::get('countries', [CountryController::class, 'index']);
    Route::get('countries/{country}', [CountryController::class, 'show']);
    Route::get('animal_categories', [AnimalCategoryController::class, 'index']);
    Route::get('animal_categories/{animal_category}', [AnimalCategoryController::class, 'show']);
    Route::get('ad_categories', [AdCategoryController::class, 'index']);
});

Route::group(['prefix' => 'profile', 'middleware' => ['auth:sanctum']], function(){
    Route::post('update', [AuthController::class, 'update_profile']);
    Route::delete('delete', [AuthController::class, 'delete_profile']);
});
