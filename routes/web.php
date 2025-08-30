<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\Teacher\SubstitutionController as TeacherSubstitutionController;
use App\Http\Controllers\Admin\SubstitutionController as AdminSubstitutionController;
use App\Http\Controllers\Teacher\AbsenceController as TeacherAbsenceController;
use App\Http\Controllers\Admin\AbsenceController as AdminAbsenceController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama -> redirect ke login
Route::get('/', function () {
    return redirect()->route('login.form');
});

// ---------------- AUTH ----------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ---------------- GURU ----------------
Route::middleware(['auth', 'role:guru'])->group(function () {
    // ABSENCES (tanpa destroy)
    Route::get('/guru/absences', [TeacherAbsenceController::class, 'index'])->name('guru.absences.index');
    Route::get('/guru/absences/create', [TeacherAbsenceController::class, 'create'])->name('guru.absences.create');
    Route::post('/guru/absences', [TeacherAbsenceController::class, 'store'])->name('guru.absences.store');
    Route::get('/guru/absences/{id}', [TeacherAbsenceController::class, 'show'])->name('guru.absences.show');
    Route::get('/guru/absences/{id}/edit', [TeacherAbsenceController::class, 'edit'])->name('guru.absences.edit');
    Route::put('/guru/absences/{id}', [TeacherAbsenceController::class, 'update'])->name('guru.absences.update');

    // SUBSTITUTIONS (tanpa destroy)
    Route::get('/guru/substitutions', [TeacherSubstitutionController::class, 'index'])->name('guru.substitutions.index');
    Route::get('/guru/substitutions/create', [TeacherSubstitutionController::class, 'create'])->name('guru.substitutions.create');
    Route::post('/guru/substitutions', [TeacherSubstitutionController::class, 'store'])->name('guru.substitutions.store');
    Route::get('/guru/substitutions/{id}', [TeacherSubstitutionController::class, 'show'])->name('guru.substitutions.show');
    Route::get('/guru/substitutions/{id}/edit', [TeacherSubstitutionController::class, 'edit'])->name('guru.substitutions.edit');
    Route::put('/guru/substitutions/{id}', [TeacherSubstitutionController::class, 'update'])->name('guru.substitutions.update');
});

// ---------------- ADMIN ----------------
Route::middleware(['auth', 'role:admin'])->group(function () {
    // User Management (opsional)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // Teachers
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{id}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

    // Classes
    Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [SchoolClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [SchoolClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{id}', [SchoolClassController::class, 'show'])->name('classes.show');
    Route::get('/classes/{id}/edit', [SchoolClassController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{id}', [SchoolClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{id}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

    // Absences (full CRUD)
    Route::get('/admin/absences', [AdminAbsenceController::class, 'index'])->name('admin.absences.index');
    Route::get('/admin/absences/create', [AdminAbsenceController::class, 'create'])->name('admin.absences.create');
    Route::post('/admin/absences', [AdminAbsenceController::class, 'store'])->name('admin.absences.store');
    Route::get('/admin/absences/{id}', [AdminAbsenceController::class, 'show'])->name('admin.absences.show');
    Route::get('/admin/absences/{id}/edit', [AdminAbsenceController::class, 'edit'])->name('admin.absences.edit');
    Route::put('/admin/absences/{id}', [AdminAbsenceController::class, 'update'])->name('admin.absences.update');
    Route::delete('/admin/absences/{id}', [AdminAbsenceController::class, 'destroy'])->name('admin.absences.destroy');

    // Substitutions (full CRUD)
    Route::get('/admin/substitutions', [AdminSubstitutionController::class, 'index'])->name('admin.substitutions.index');
    Route::get('/admin/substitutions/create', [AdminSubstitutionController::class, 'create'])->name('admin.substitutions.create');
    Route::post('/admin/substitutions', [AdminSubstitutionController::class, 'store'])->name('admin.substitutions.store');
    Route::get('/admin/substitutions/{id}', [AdminSubstitutionController::class, 'show'])->name('admin.substitutions.show');
    Route::get('/admin/substitutions/{id}/edit', [AdminSubstitutionController::class, 'edit'])->name('admin.substitutions.edit');
    Route::put('/admin/substitutions/{id}', [AdminSubstitutionController::class, 'update'])->name('admin.substitutions.update');
    Route::delete('/admin/substitutions/{id}', [AdminSubstitutionController::class, 'destroy'])->name('admin.substitutions.destroy');
});
