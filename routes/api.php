<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\InviteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MagicLinkController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\WellnessController;
use App\Http\Controllers\PillarController;

Route::post('/login', [LoginController::class, 'login']);

Route::post('/invite', [InviteController::class, 'invite']);

Route::get('/magic-link/user', [MagicLinkController::class, 'getUserByToken']);

Route::get('/verify-email', [OtpController::class, 'verifyEmail']);
Route::get('/send-otp', [OtpController::class, 'sendOtp']);
Route::get('/verify-otp', [OtpController::class, 'verifyOtp']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/profile', [UserProfileController::class, 'saveProfile']);

    Route::get('/wellness-interests', [WellnessController::class, 'index']);
    Route::post('/wellness-interests', [WellnessController::class, 'store']);

    Route::get('/wellbeing-pillars', [PillarController::class, 'index']);
    Route::post('/wellbeing-pillars', [PillarController::class, 'store']);
    Route::post('/logout', [LoginController::class, 'logout']);
});
