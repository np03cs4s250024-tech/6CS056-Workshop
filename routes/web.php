
<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Routes accessible only to guests
Route::middleware('guest')->group(function () {

    // Display login form
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Handle login submission
    Route::post('/login', [AuthController::class, 'login']);

    // Display registration form
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Handle registration submission
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes accessible only to authenticated users
Route::middleware('auth')->group(function () {

    // Handle logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Student data route for AJAX search and pagination
    // Must be before the Student resource route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student resource routes
    Route::resource('students', StudentController::class);

    // Course search route
    // Must be before the Course resource route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course resource routes
    Route::resource('courses', CourseController::class);
});
