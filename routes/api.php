<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LightController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/lights', [LightController::class, 'index']);
Route::get('/lights/{lampID}', [LightController::class, 'view']);
Route::get('/lights/switch/{lampID}', [LightController::class, 'switch']);
// Route::get('/api/livingroom/desks/on', )
