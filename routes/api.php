<?php

use App\Http\Controllers\CardStackController;
use App\Http\Controllers\CardCourseController;
use App\Http\Controllers\CardController;

use App\Http\Controllers\CourseStacksController;
use App\Http\Controllers\CourseCardsController;
use App\Http\Controllers\CourseController;

use App\Http\Controllers\CoursePublicController;

use App\Http\Controllers\FaqController;

use App\Http\Controllers\GroupingController;
use App\Http\Controllers\GroupingUsersController;
use App\Http\Controllers\GroupingCoursesController;

use App\Http\Controllers\RatingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleUsersController;

use App\Http\Controllers\StackController;
use App\Http\Controllers\StackCardsController;
use App\Http\Controllers\StackCourseController;

use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketSenderController;
use App\Http\Controllers\TicketReceiverController;

use App\Http\Controllers\TeacherApplicationController;

use App\Http\Controllers\UserinfoController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryCardsController;

use App\Http\Controllers\LearnprogressController;

use App\Http\Controllers\Admin;

use App\Http\Controllers\AuthController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/validatetoken', [AuthController::class, 'validatetoken']);
Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// grouping routes
Route::get('/grouping/search', [GroupingController::class, 'search'])->middleware('auth:sanctum');
Route::post('/grouping', [GroupingController::class, 'store'])->middleware('auth:sanctum');
Route::get('/user/groups', [GroupingController::class, 'userGroups'])->middleware('auth:sanctum');
Route::delete('/grouping/{grouping}/members/{member}', [GroupingController::class, 'removeMember'])->middleware('auth:sanctum');
Route::post('/grouping/{grouping}/members', [GroupingController::class, 'addMember'])->middleware('auth:sanctum');
Route::post('/grouping/{grouping}/join', [GroupingController::class, 'join'])->middleware('auth:sanctum');
Route::apiResource('grouping.users', GroupingUsersController::class)->only(['index']);
Route::apiResource('grouping', GroupingController::class)->middleware('auth:sanctum');

//grouping_courses
Route::get('/grouping/{groupingId}/courses', [GroupingCoursesController::class, 'getCourses'])->middleware('auth:sanctum');
Route::post('/grouping/{groupingId}/assign-courses', [GroupingCoursesController::class, 'assignCourses'])->middleware('auth:sanctum');
Route::delete('/grouping/{groupingId}/courses/{courseId}', [GroupingCoursesController::class, 'removeCourse'])->middleware('auth:sanctum');

// course routes
Route::apiResource('course.stacks', CourseStacksController::class)->only(['index'])->middleware('auth:sanctum');
Route::apiResource('course.cards', CourseCardsController::class)->only(['index'])->middleware('auth:sanctum');
Route::get('course/{courseId}/pendingCards/', [CourseCardsController::class, 'pendingCards'])->middleware('auth:sanctum');
Route::apiResource('course', CourseController::class)->middleware('auth:sanctum');
// public courses routes
Route::get('coursepublic/joined', [CoursePublicController::class, 'joined'])->middleware('auth:sanctum');
Route::apiResource('coursepublic', CoursePublicController::class)->only(['index', 'store'])->middleware('auth:sanctum');
// stack routes
Route::apiResource('stack.cards', StackCardsController::class)->only(['index']);
Route::apiResource('stack.course', StackCourseController::class)->only(['index']);
Route::get('stack/{stackId}/pendingCards/', [StackCourseController::class, 'pendingCards'])->middleware('auth:sanctum');
Route::apiResource('stack', StackController::class)->middleware('auth:sanctum');
Route::get('/nlaststacks/{nStacks}', [StackController::class, 'nRecentlyLearnedStacks'])->middleware('auth:sanctum');
// card routes
Route::apiResource('card.stack', CardStackController::class)->only(['index']);
Route::apiResource('card.course', CardCourseController::class)->only(['index']);
Route::apiResource('card', CardController::class)->middleware('auth:sanctum');
// category routes
Route::apiResource('category.cards', CategoryCardsController::class)->only(['index', 'show']);
Route::apiResource('category', CategoryController::class)->except(['update', 'destroy']);
// userinfo routes
Route::apiResource('userinfo', UserinfoController::class)->only(['index'])->middleware('auth:sanctum');
Route::put('/userinfo', [UserinfoController::class, 'updateSelf'])->middleware('auth:sanctum');
Route::post('/userinfo/avatar', [UserinfoController::class, 'uploadAvatar'])->middleware('auth:sanctum');
Route::get('/search/userinfos', [UserinfoController::class, 'searchUserinfos']);
Route::delete('/userinfo/deleteaccount', [UserinfoController::class, 'deleteAccount'])->middleware('auth:sanctum');

// role routes
Route::get('/myteachers', [RoleUsersController::class, 'teachersOfGroupings'])->middleware('auth:sanctum');
Route::apiResource('role.users', RoleUsersController::class)->only(['index'])->middleware('auth:sanctum');
Route::apiResource('role', RoleController::class)->only(['index', 'show'])->middleware('auth:sanctum');
// teacher application routes
Route::apiResource('applyteacher', TeacherApplicationController::class)->except(['destroy'])->middleware('auth:sanctum');
// ticket routes
Route::apiResource('ticket', TicketController::class)->except(['update', 'destroy'])->middleware('auth:sanctum');
Route::post('/contactAdmin', [TicketController::class, 'contactAdmin'])->middleware('auth:sanctum');
Route::get('/admintickets', [TicketController::class, 'adminTickets'])->middleware('auth:sanctum');
// faq routes
Route::apiResource('faq', FaqController::class)->only(['index', 'show']);
// learnprogress routes
Route::apiResource('learnprogress', LearnprogressController::class)->except(['destroy'])->middleware('auth:sanctum');
Route::get('/progress/card/{id?}', [LearnprogressController::class, 'cardProgress'])->middleware('auth:sanctum');
Route::get('/progress/stack/{id?}', [LearnprogressController::class, 'stackProgress'])->middleware('auth:sanctum');
Route::get('/progress/course/{id?}', [LearnprogressController::class, 'courseProgress'])->middleware('auth:sanctum');
Route::put('/course/{id}/reset', [CourseController::class, 'resetProgress'])->middleware('auth:sanctum');

Route::apiResource('rating', RatingController::class)->except(['destroy'])->middleware('auth:sanctum');

//Admin action routes
Route::apiResource('admin/faqs', Admin\AdminFaqController::class)->middleware('auth:sanctum');
