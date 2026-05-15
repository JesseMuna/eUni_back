<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TutorUnitController;
use App\Http\Controllers\UnitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/courses', [TutorUnitController::class, 'getCourses']);
Route::get('/courses/{course}/units', [TutorUnitController::class, 'getUnitsByCourse']);
Route::apiResource('courses', CourseController::class);
Route::apiResource('courses.units', UnitController::class)->only(['index', 'store', 'destroy', 'update']);

// Protected — only logged in tutors
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/tutor/units', [TutorUnitController::class, 'storeUnits']);
    Route::get('/tutor/units', [TutorUnitController::class, 'myUnits']);
    Route::post('/user/profile', [AuthController::class, 'update']);
    Route::get('/tutors/search', [TutorUnitController::class, 'searchTutors']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/tutor/bookings', [BookingController::class, 'tutorBookings']);
    Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus']);
    Route::post('/user/profile-picture', [AuthController::class, 'uploadProfilePicture']);
    Route::post('/user/profile', [AuthController::class, 'update']);
    Route::get('user/me', [AuthController::class, 'userInfo']);
    Route::get('/user-info', [AuthController::class, 'userInfo']);
    Route::put('/update', [AuthController::class, 'update']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);
    });