<?php

use Illuminate\Support\Facades\Route;

use Lareon\Modules\Questionnaire\App\Http\Controllers\Ajax\Admin\Inboxes\AnalyticsController;


Route::prefix('questionnaire')->name('questionnaire.')->group(function () {
    Route::get('analytics', [AnalyticsController::class ,'get'])->name('analytics.get');

});

