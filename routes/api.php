<?php

use App\Http\Controllers\Api\V1\PostcodeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
Route::prefix('v1')
    ->name('bazride.api.')->group(function () {
    Route::get('postcode/{postcode?}', PostcodeController::class)
        ->name('postcode');
});

