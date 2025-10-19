<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Ajax\Admin\Chapters\ChaptersController;
use Modules\Academy\Http\Controllers\Ajax\Admin\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Ajax\Admin\Episodes\EpisodesController;
use Modules\Academy\Http\Controllers\Ajax\Admin\Groups\GroupsController;

Route::prefix('academy')->name('academy.')->group(function () {
    Route::post('/groups/get', [GroupsController::class, 'get'])->name('group.get');
    Route::post('/courses/get', [CoursesController::class, 'get'])->name('courses.get');
    Route::post('/chapters/get', [ChaptersController::class, 'get'])->name('chapters.get');
    Route::post('/episodes/get', [EpisodesController::class, 'get'])->name('episodes.get');
});
