<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/jobs', [ApiController::class, 'jobs']);
    Route::get('/jobs/{id}/units', [ApiController::class, 'jobUnits']);
    Route::patch('/job-units/{id}/stage', [ApiController::class, 'updateJobUnitStage']);
    Route::post('/time-records', [ApiController::class, 'timeRecords']);
    Route::get('/parts/{part}/stock', [ApiController::class, 'partStock']);
    Route::post('/stock-takes/{id}/count', [ApiController::class, 'stockTakeCount']);
});
