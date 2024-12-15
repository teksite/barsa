<?php


use Illuminate\Support\Facades\Route;
use Modules\Newsletter\Http\Controllers\Ajax\Client\Newsletter\MailsController;

Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('newsletters/store', [MailsController::class, 'store'])->name('newsletters.store');
});
