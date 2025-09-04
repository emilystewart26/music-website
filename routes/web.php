<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home']);

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show']);
