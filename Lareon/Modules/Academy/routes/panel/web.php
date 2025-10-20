<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Panel\Courses\CoursesController;


Route::prefix('academy')->name('academy.')->group(function () {
    Route::get('/courses',[CoursesController::class,'index'])->name('courses.index');
});
