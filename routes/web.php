<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;



Route::get('/',[HotelController::class,'hotel'])->name('hotels');

Route::get('login',[AuthController::class,'showLoginForm'])->name('login');

Route::post('login',[AuthController::class,'login']);

Route::get('register',[AuthController::class,'Register'])->name('register');

Route::post('register',[AuthController::class,'registerForm']);




Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
    ->middleware('auth')
    ->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');



Route::get('/test-key', function () {
    dd(config('services.recaptcha.site_key'));
});











