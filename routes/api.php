<?php

use App\Http\Controllers\CepController;
use App\Http\Controllers\WeatherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/cep/{cep}', [CepController::class, 'search']);

Route::prefix('weather')->group(function () {
    Route::post('/search', [WeatherController::class, 'search']);
    Route::post('/save', [WeatherController::class, 'save']);
    Route::get('/history', [WeatherController::class, 'history']);
    Route::get('/compare', [WeatherController::class, 'compare']);
    Route::get('/cities', [WeatherController::class, 'cities']);
});
