<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Ajax\Admin\Courses\ChaptersController;
use Modules\Academy\Http\Controllers\Ajax\Admin\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Ajax\Admin\Episodes\EpisodesController;


Route::prefix('courses')->name('courses.')->group(function () {
    Route::post('/get', [CoursesController::class, 'get'])->name('get');
    Route::post('/chapters/get', [ChaptersController::class, 'get'])->name('chapters.get');
});

Route::prefix('episodes')->name('episodes.')->group(function () {
    Route::post('/get', [EpisodesController::class, 'get'])->name('get');
});
