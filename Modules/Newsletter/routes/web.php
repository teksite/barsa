<?php

use Illuminate\Support\Facades\Route;
use Modules\Newsletter\Http\Controllers\Web\Client\Newsletter\MailsController;
use Modules\System\Http\Controllers\Web\Client\Platform\PagesController;

Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('newsletters/store', [MailsController::class, 'store'])->name('newsletters.store');
});


