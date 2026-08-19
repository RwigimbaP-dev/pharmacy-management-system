<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Custom authentication routes (no Breeze/Jetstream)
|--------------------------------------------------------------------------
| Only patients self-register. Doctor/pharmacist/admin accounts are
| created by an admin (see DoctorController + a future UserController)
| so clinical/inventory roles can't be self-assigned at signup.
*/

Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])
        ->middleware('throttle:6,1'); // basic anti-bot/spam throttle on account creation

    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1'); // in addition to the per-email lockout inside the controller
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
