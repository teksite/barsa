<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Panel\Courses\CoursesController;


Route::prefix('courses')->name('academy.')->group(function () {
    Route::get('/',[CoursesController::class,'index'])->name('courses.index');
});
