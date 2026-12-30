    <?php

use App\Http\Controllers\Api\PenghuniApiController;
use App\Http\Controllers\Api\TipeKamarApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Nama route diberi awalan "api." agar tidak menimpa route web penghuni.index, penghuni.store, dst.
Route::apiResource('penghuni', PenghuniApiController::class)->names('api.penghuni');

// Fitur A (Basmal) - REST API tipe kamar
Route::apiResource('tipe-kamar', TipeKamarApiController::class)->names('api.tipe-kamar');
