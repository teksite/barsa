<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Courses\CoursesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Episodes\EpisodesController;

Route::prefix('courses')->name('courses.')->group(function () {

    Route::get('/{course:slug}/{episode:slug}' , [EpisodesController::class ,'show'])->name('episodes.show');
//    Route::get('/{course:slug}' , [CoursesController::class ,'show'])->name('show');
    Route::get('/' , [CoursesController::class ,'index'])->name('index');
});


