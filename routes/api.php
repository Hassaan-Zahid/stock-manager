<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockUploadController;
use App\Http\Controllers\StockApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/upload-stock', [StockUploadController::class, 'upload']);
Route::get('/import-status', [StockUploadController::class, 'getImportStatus']);

Route::get('/compare-dates', [StockApiController::class, 'compareDates']);
Route::get('/period-change', [StockApiController::class, 'periodChange']);
