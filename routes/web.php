<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ===== 1. អ្នកមិនទាន់ Login (guest) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ===== 2. ត្រូវ Login (គ្រូ និង admin) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ទំព័រដើម → Dashboard
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // កត់វត្តមាន (គ្រូឃើញតែថ្នាក់ខ្លួនឯង)
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    // របាយការណ៍ប្រចាំខែ
    Route::get('/report', [AttendanceController::class, 'report'])->name('attendances.report');

    // គ្រប់គ្រងសិស្ស (គ្រូ៖ តែថ្នាក់ខ្លួន · admin៖ គ្រប់ថ្នាក់) — ពិនិត្យសិទ្ធិក្នុង StudentController
    Route::resource('students', StudentController::class)->except('show');

    // ===== 3. សម្រាប់តែ admin =====
    Route::middleware('admin')->group(function () {
        Route::resource('classrooms', ClassroomController::class)->except('show');
        Route::resource('teachers', TeacherController::class)->except('show');
    });
});
