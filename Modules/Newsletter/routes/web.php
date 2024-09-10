<?php

use Illuminate\Support\Facades\Route;
use Modules\Newsletter\Http\Controllers\Web\Client\Newsletters\NewsletterController;


Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('newsletter/store', [NewsletterController::class, 'store'])->name('newsletters.store');
});
