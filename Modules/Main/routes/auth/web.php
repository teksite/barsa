<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Web\Auth\LoginByOTPsController;
use Modules\Main\Http\Controllers\Web\Auth\OTPsController;

Route::middleware(['throttle:5,1'])->group(function () {
    Route::name('otp.')->group(function () {
        Route::post('send-otp', [OTPsController::class, 'send'])->name('send');
        Route::post('login', [LoginByOTPsController::class, 'login'])->name('login');
    });
});

