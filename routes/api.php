<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TestApiController;
use App\Http\Controllers\Api\V1\CourseController; // <-- ADD THIS LINE
use App\Http\Controllers\Api\V1\AuthController;

Route::post('register', [AuthController::class,'register']);
Route::post('login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {

// Course Routes
Route::post('course',[CourseController::class,'store']);
Route::get('course',[CourseController::class,'index']);
Route::get('course/{id}',[CourseController::class,'show']);
Route::delete('course/{id}',[CourseController::class,'destroy']);
Route::put('course/{id}',[CourseController::class,'update']);
Route::post('logout', [AuthController::class,'logout']);


});


