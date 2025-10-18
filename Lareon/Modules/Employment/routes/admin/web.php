<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Applications\ApplicationsController;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Vacancies\VacanciesController;

Route::prefix('employments')->name('employments.')->group(function () {
    Route::resource('vacancies', VacanciesController::class);
    Route::resource('applications', ApplicationsController::class);
});
