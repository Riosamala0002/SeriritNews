<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsApiController;

Route::get('/test-api', function () {
    return response()->json([
        'status' => true,
        'message' => 'API berhasil diakses',
        'data' => null
    ]);


});

Route::get('/news', [NewsApiController::class, 'index']);
Route::post('/news', [NewsApiController::class, 'store']);
Route::delete('/news/{id}', [NewsApiController::class, 'destroy']);
