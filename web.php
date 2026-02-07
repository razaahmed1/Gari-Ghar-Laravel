<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;

// Main Home Route - Cleaned up to use AdController
Route::get('/', [AdController::class, 'index'])->name('home');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Password Reset Routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.email');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('password.verify.form');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('password.verify');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Feedback Routes
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'submit'])->name('feedback.submit');

// About Us Route
Route::get('/about-us', function () {
    return view('about-us');
})->name('about-us');

// Public Ad Routes
Route::get('/ads', [AdController::class, 'list'])->name('ads.index');
Route::get('/ads/{ad}', [AdController::class, 'show'])->name('ads.show');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/post-ad', [AdController::class, 'create'])->name('ads.create');
    Route::post('/post-ad', [AdController::class, 'store'])->name('ads.store');
    Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->name('ads.destroy');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});