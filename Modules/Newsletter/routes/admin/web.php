<?php

use Illuminate\Support\Facades\Route;
use Modules\Newsletter\Http\Controllers\Web\Admin\NewsLetters\MailsListController;
use Modules\Newsletter\Http\Controllers\Web\Admin\NewsLetters\SendMailsController;

Route::prefix('newsletters')->name('newsletters.')->group(callback: function () {
    Route::resource('mails', MailsListController::class);
    Route::resource('send', SendMailsController::class);
});
