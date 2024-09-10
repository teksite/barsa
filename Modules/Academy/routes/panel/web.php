<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Web\Panel\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Web\Panel\Episodes\ViewedEpisodesController;

Route::prefix('courses')->name('courses.')->middleware('can:client-course-read')->group(function (){
    Route::get('/episodes',[ViewedEpisodesController::class,'index'])->name('episodes.views');
    Route::get('/',[CoursesController::class,'index'])->name('available');
});
