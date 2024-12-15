<?php


use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Web\Panel\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Web\Panel\Episodes\EpisodesController;

Route::prefix('courses')->name('academy.')->group(function () {
    Route::get('/',[CoursesController::class,'index'])->name('courses.index');
    Route::get('episodes',[EpisodesController::class,'index'])->name('episodes.index');
});
