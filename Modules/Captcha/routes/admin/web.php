<?php


use Illuminate\Support\Facades\Route;
use Modules\Captcha\Http\Controllers\Web\Admin\SettingController;

Route::prefix('setting/captcha')->name('settings.captcha.')->group(function(){
    Route::get('/', [SettingController::class, 'edit'])->name('edit');
    Route::patch('/', [SettingController::class, 'update'])->name('update');
});
