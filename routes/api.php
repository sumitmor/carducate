<?php

use App\Http\Controllers\CardStackController;
use App\Http\Controllers\CardCourseController;
use App\Http\Controllers\CardController;

use App\Http\Controllers\CourseStacksController;
use App\Http\Controllers\CourseCardsController;
use App\Http\Controllers\CourseController;

use App\Http\Controllers\FaqController;

use App\Http\Controllers\GroupingController;
use App\Http\Controllers\GroupingUsersController;
use App\Http\Controllers\GroupingCoursesController;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleUsersController;

use App\Http\Controllers\StackController;
use App\Http\Controllers\StackCardsController;
use App\Http\Controllers\StackCourseController;

use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketSenderController;
use App\Http\Controllers\TicketReceiverController;

use App\Http\Controllers\UserinfoController;
use App\Http\Controllers\UserinfoUserController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryCardsController;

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
Route::apiResource('card.stack', CardStackController::class);
Route::apiResource('card.course', CardCourseController::class);
Route::apiResource('card', CardController::class);

// course routes
Route::apiResource('course.stacks', CourseStacksController::class);
Route::apiResource('course.cards', CourseCardsController::class);
Route::apiResource('course', CourseController::class);

// faq routes
Route::apiResource('faq', FaqController::class);

// grouping routes
Route::apiResource('grouping.users', GroupingUsersController::class);
Route::apiResource('grouping.courses', GroupingCoursesController::class);
Route::apiResource('grouping', GroupingController::class);

// role routes
Route::apiResource('role.users', RoleUsersController::class);
Route::apiResource('role', RoleController::class);

// stack routes
Route::apiResource('stack.cards', StackCardsController::class);
Route::apiResource('stack.course', StackCourseController::class);
Route::apiResource('stack', StackController::class);

// ticket routes
Route::apiResource('ticket.sender', TicketSenderController::class);
Route::apiResource('ticket.receiver', TicketReceiverController::class);
Route::apiResource('ticket', TicketController::class);

// userinfo routes
Route::apiResource('userinfo.user', UserinfoUserController::class);
Route::apiResource('userinfo', UserinfoController::class);

// category routes
Route::post('category', [CategoryController::class, 'store']);
Route::apiResource('category.cards', CategoryCardsController::class);
Route::apiResource('category', CategoryController::class);