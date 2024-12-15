<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\AcademyController;
use Modules\Academy\Http\Controllers\Web\Client\Courses\CourseController;
use Modules\Academy\Http\Controllers\Web\Client\Episodes\EpisodesController;
use Modules\System\Http\Controllers\Web\Client\Platform\PagesController;

Route::prefix('courses')->name('courses.')->group(function () {

    Route::get('/{course:slug}/{episode:slug}' , [EpisodesController::class ,'show'])->name('episodes.show');
//    Route::get('/{course:slug}' , [CoursesController::class ,'show'])->name('show');
    Route::get('/' , [CourseController::class ,'index'])->name('index');
});


