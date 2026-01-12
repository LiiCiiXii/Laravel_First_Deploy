<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello', function () {
    return "Hello World";
});

Route::get('test', function () {
    return "test";
});

Route::get('/test1', [TestController::class,"test1"]);

Route::get('/test2', [TestController::class,"test2"]);
