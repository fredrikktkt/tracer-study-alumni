<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\StatistikController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showEmailForm'])->name('register.email');
    Route::post('/register', [RegisterController::class, 'submitEmail']);

    Route::get('/register/verify', [RegisterController::class, 'showVerifyForm'])->name('register.verify');
    Route::post('/register/verify', [RegisterController::class, 'submitVerify']);

    Route::get('/register/password', [RegisterController::class, 'showPasswordForm'])->name('register.password');
    Route::post('/register/password', [RegisterController::class, 'submitPassword']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/register/profile', [RegisterController::class, 'showProfileForm'])->name('register.profile');
    Route::post('/register/profile', [RegisterController::class, 'submitProfile']);

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/profile', [AlumniController::class, 'profile'])->name('alumni.profile');
    Route::post('/profile', [AlumniController::class, 'update'])->name('alumni.update');

    Route::get('/survey', [SurveyController::class, 'index'])->name('survey.index');
    Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');

    Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik.index');
});

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/register/email', [RegisterController::class, 'submitEmail']);
});

Route::middleware('throttle:3,10')->group(function () {
    Route::post('/register/verify', [RegisterController::class, 'submitVerify']);
});