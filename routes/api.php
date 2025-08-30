<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\SubstitutionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ---------------- AUTH ----------------
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/register', [AuthController::class, 'register']); // default role = guru

// ---------------- ADMIN ONLY ----------------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);

    // Teachers
    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::post('/teachers', [TeacherController::class, 'store']);
    Route::get('/teachers/{id}', [TeacherController::class, 'show']);
    Route::put('/teachers/{id}', [TeacherController::class, 'update']);
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy']);

    // Classes
    Route::get('/classes', [SchoolClassController::class, 'index']);
    Route::post('/classes', [SchoolClassController::class, 'store']);
    Route::get('/classes/{id}', [SchoolClassController::class, 'show']);
    Route::put('/classes/{id}', [SchoolClassController::class, 'update']);
    Route::delete('/classes/{id}', [SchoolClassController::class, 'destroy']);

    // Absences
    Route::get('/absences', [AbsenceController::class, 'index']);
    Route::post('/absences', [AbsenceController::class, 'store']);
    Route::get('/absences/{id}', [AbsenceController::class, 'show']);
    Route::put('/absences/{id}', [AbsenceController::class, 'update']);
    Route::delete('/absences/{id}', [AbsenceController::class, 'destroy']);

    // Substitutions
    Route::get('/substitutions', [SubstitutionController::class, 'index']);
    Route::post('/substitutions', [SubstitutionController::class, 'store']);
    Route::get('/substitutions/{id}', [SubstitutionController::class, 'show']);
    Route::put('/substitutions/{id}', [SubstitutionController::class, 'update']);
    Route::delete('/substitutions/{id}', [SubstitutionController::class, 'destroy']);
});

// ---------------- GURU ----------------
Route::middleware(['auth:sanctum', 'role:guru'])->group(function () {
    Route::get('/guru/absences', [AbsenceController::class, 'index']);   // lihat daftar absence
    Route::post('/guru/absences', [AbsenceController::class, 'store']); // input absence
    Route::get('/guru/absences/{id}', [AbsenceController::class, 'show']);
});
