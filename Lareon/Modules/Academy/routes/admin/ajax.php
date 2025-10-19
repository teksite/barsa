<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\CourseGroups\GroupsController;
use Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Courses\ChaptersController;
use Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Courses\CoursesController;
use Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Episodes\EpisodesController;


Route::prefix('academy')->name('academy.')->group(function () {
    Route::get('/groups/get', [GroupsController::class, 'get'])->name('group.get');
    Route::get('/courses/get', [CoursesController::class, 'get'])->name('courses.get');
    Route::get('/chapters/get', [ChaptersController::class, 'get'])->name('chapters.get');
    Route::get('/episodes/get', [EpisodesController::class, 'get'])->name('episodes.get');
});
