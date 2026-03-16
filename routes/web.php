<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;


// Login Routes
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/logout', [AuthController::class,'logout']);


// Root redirect
Route::get('/', function () {
    return redirect('/login');
});


// Dashboard
Route::get('/dashboard', [DashboardController::class,'index']);


// Student + Course modules
Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);