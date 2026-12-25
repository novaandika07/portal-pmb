<?php

use App\Http\Controllers\Admin\AdmissionPathController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/jalur-seleksi', [PublicController::class, 'admissionPaths'])->name('admission-paths.index');
Route::post('/jalur-seleksi', [PublicController::class, 'storeInquiry'])
    ->middleware('throttle:5,1')
    ->name('inquiries.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('admission-paths', AdmissionPathController::class);
        Route::resource('inquiries', InquiryController::class);
    });
