<?php

use Illuminate\Support\Facades\Route;
use Modules\SocialAuthentication\Http\Controllers\Web\Auth\Auth\AuthenticationsController;

Route::middleware('guest')->prefix('/social')->name('social.')->group(function () {
    Route::get('/',[AuthenticationsController::class,'redirect'])->name('redirect');
    Route::get('/callback',[AuthenticationsController::class,'callback'])->name('callback');
});
