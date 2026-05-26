<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LicenseController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API Works'
    ]);
});

Route::post('/check-license', [LicenseController::class, 'check']);
Route::post('/generate-license', [LicenseController::class, 'generate']);
Route::post('/disable-license/{id}', [LicenseController::class, 'disable']);

Route::delete('/delete-license/{id}', [LicenseController::class, 'delete']);
Route::get('/licenses', [LicenseController::class, 'all']);
