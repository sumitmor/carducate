<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GroupingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StackController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserinfoController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// card route
Route::apiResource('card', CardController::class);

// course route
Route::apiResource('course', CourseController::class);

// faq route
Route::apiResource('faq', FaqController::class);

// grouping route
Route::apiResource('grouping', GroupingController::class);

// role route
Route::apiResource('role', RoleController::class);

// stack route
Route::apiResource('stack', StackController::class);

// ticket route
Route::apiResource('ticket', TicketController::class);

// userinfo route
Route::apiResource('userinfo', UserinfoController::class);
