<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GroupingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StackController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserinfoController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// card routes
Route::get('card/{id}/stack/', [CardController::class, 'showStack']);
Route::get('card/{id}/course/', [CardController::class, 'showCourse']);
Route::apiResource('card', CardController::class);

// course routes
Route::get('course/{id}/stacks/', [CourseController::class, 'showStacks']);
Route::get('course/{id}/cards/', [CourseController::class, 'showCards']);
Route::apiResource('course', CourseController::class);

// faq routes
Route::apiResource('faq', FaqController::class);

// grouping routes
Route::get('grouping/{id}/users/', [GroupingController::class, 'showUsers']);
Route::get('grouping/{id}/courses/', [GroupingController::class, 'showCourses']);
Route::apiResource('grouping', GroupingController::class);

// role routes
Route::get('role/{id}/users/', [RoleController::class, 'showUsers']);
Route::apiResource('role', RoleController::class);

// stack routes
Route::get('stack/{id}/cards/', [StackController::class, 'showCards']);
Route::get('stack/{id}/course/', [StackController::class, 'showCourse']);
Route::apiResource('stack', StackController::class);

// ticket routes
Route::get('ticket/{id}/users/', [TicketController::class, 'showUsers']);
Route::apiResource('ticket', TicketController::class);

// userinfo routes
Route::get('userinfo/{id}/user/', [UserinfoController::class, 'showUser']);
Route::apiResource('userinfo', UserinfoController::class);

// category routes
Route::apiResource('category', CategoryController::class);