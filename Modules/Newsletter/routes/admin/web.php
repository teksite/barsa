<?php

use Illuminate\Support\Facades\Route;
use Modules\Newsletter\Http\Controllers\Web\Admin\Newsletters\EmailsController;

Route::prefix('newsletters')->name('newsletters.')->group(function () {
    Route::resource('emails', EmailsController::class);

});
