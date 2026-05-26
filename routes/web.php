<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\LicenseController;

Route::get('/admin/licenses', [
    LicenseController::class,
    'index'
]);

Route::post('/admin/licenses/generate', [
    LicenseController::class,
    'generate'
]);

Route::post('/admin/licenses/disable/{id}', [
    LicenseController::class,
    'disable'
]);

Route::delete('/admin/licenses/delete/{id}', [
    LicenseController::class,
    'delete'
]);
