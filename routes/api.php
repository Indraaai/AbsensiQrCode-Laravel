<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AbsensiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kamu dapat mendaftarkan route untuk API. Route ini otomatis
| dimuat oleh RouteServiceProvider dalam grup middleware "api".
|
*/

Route::middleware('api')->group(function () {
    Route::post('/absensi/scan', [AbsensiController::class, 'scan']);
});
