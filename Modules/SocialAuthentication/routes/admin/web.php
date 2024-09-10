<?php

use Illuminate\Support\Facades\Route;
use Modules\SocialAuthentication\Http\Controllers\Web\Admin\Settings\SettingController;

Route::prefix('settings/social_auth')->name('settings.socialAuth.')->group(function(){
    Route::get('/', [SettingController::class, 'edit'])->name('edit');
    Route::patch('/', [SettingController::class, 'update'])->name('update');
});
