<?php

use App\Http\Controllers\Api\ImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes pour l'API Images
Route::prefix('v1')->group(function () {
    Route::apiResource('images', ImageController::class);
    
    // Route supplémentaire pour obtenir l'URL publique d'une image
    Route::get('images/{id}/url', [ImageController::class, 'getPublicUrl']);
});
