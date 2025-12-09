<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerformanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/performance-test', [PerformanceController::class, 'index']);
