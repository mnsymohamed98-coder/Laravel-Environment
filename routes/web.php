
<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Courses Routes

Route::get('/', [CourseController::class, 'index']);

Route::post('/courses', [CourseController::class, 'store']);

Route::post('/courses/delete/{id}', [CourseController::class, 'destroy']);

Route::get('/courses/edit/{id}', [CourseController::class, 'edit']);

Route::post('/courses/update', [CourseController::class, 'update']);

// Users Routes

Route::get('/users', [UserController::class, 'index']);

Route::post('/users', [UserController::class, 'store']);

Route::get('/users/edit/{id}', [UserController::class, 'edit']);

Route::post('/users/update/{id}', [UserController::class, 'update']);

Route::post('/users/delete/{id}', [UserController::class, 'destroy']);
