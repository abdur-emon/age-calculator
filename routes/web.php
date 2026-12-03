<?php

use App\Http\Controllers\AgeCalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/app', [AgeCalculatorController::class, 'index'])
    ->name('calculator');

Route::post('/calculate', [AgeCalculatorController::class, 'calculate']);
