<?php

use App\Http\Controllers\AgeCalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/app', [AgeCalculatorController::class, 'index'])
    ->name('calculator');

Route::post('/calculate', [AgeCalculatorController::class, 'calculate']);

// Served by Laravel instead of a static public/robots.txt, which the live host's deploy
// didn't publish. No session/CSRF middleware: crawlers get plain text and no cookies.
Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow:\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->withoutMiddleware('web');
