<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Applications\ApplicationsController;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Applications\ApplicationsTrashController;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Vacancies\VacanciesController;
use Lareon\Modules\Employment\App\Http\Controllers\Web\Admin\Vacancies\VacanciesTrashController;

Route::prefix('employments')->name('employments.')->group(function () {
    Route::trashResource('vacancies', VacanciesTrashController::class);
    Route::resource('vacancies', VacanciesController::class);
    Route::trashResource('applications', ApplicationsTrashController::class);
    Route::resource('applications', ApplicationsController::class);
});
