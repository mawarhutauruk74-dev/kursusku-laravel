<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;

// LOGIN DAN PASSWORD
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// PENDAFTARAN PUBLIK TANPA LOGIN
Route::get('/pendaftaran', [EnrollmentController::class, 'showPublicRegistration'])
    ->name('registration');

Route::post('/pendaftaran', [EnrollmentController::class, 'storePublicRegistration'])
    ->name('registration.store');

// SEMUA PENGGUNA YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ADMIN DAN OPERATOR
    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::get('/courses/{course}/availability', [CourseController::class, 'availability'])
            ->name('courses.availability');

        Route::resource('courses', CourseController::class)
            ->except(['destroy']);

        Route::resource('enrollments', EnrollmentController::class)
            ->only(['index', 'create', 'store']);
    });

    // KHUSUS ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');

        Route::delete('/participants/{participant}', [EnrollmentController::class, 'destroyParticipant'])
            ->name('participants.destroy');
    });
});