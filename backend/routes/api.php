<?php

use App\Http\Controllers\Api\ConversionController;
use Illuminate\Support\Facades\Route;

Route::get('/converters', [ConversionController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/conversions', [ConversionController::class, 'store']);
    Route::get('/conversions/{conversion}', [ConversionController::class, 'show'])
        ->middleware('can:view,conversion');
    Route::get('/conversions/{conversion}/download', [ConversionController::class, 'download'])
        ->middleware('can:view,conversion');
});
