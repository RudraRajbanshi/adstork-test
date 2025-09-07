<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test1', [TestController::class, 'test1']);
Route::get('/test2', [TestController::class, 'test2']);
Route::get('/test3', [TestController::class, 'test3']);
Route::get('/test4', [TestController::class, 'test4']);