<?php

use App\Http\Controllers\FaqController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// faq routes
Route::apiResource('faq', [FaqController::class, 'index']);
Route::apiResource('faq/{id}', [FaqController::class, 'show']);