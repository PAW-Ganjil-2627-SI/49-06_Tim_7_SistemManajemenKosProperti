<?php

use App\Http\Controllers\Api\PenghuniApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Nama route diberi awalan "api." agar tidak menimpa route web penghuni.index, penghuni.store, dst.
Route::apiResource('penghuni', PenghuniApiController::class)->names('api.penghuni');
