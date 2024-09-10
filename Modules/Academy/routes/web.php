<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Web\Client\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Web\Client\Episodes\DownloadsController;
use Modules\Academy\Http\Controllers\Web\Client\Episodes\EpisodesController;


Route::middleware(['auth', 'verified'])->prefix('courses')->name('courses.')->group(function () {

    Route::prefix('/{course:slug}/{episode:slug}')->scopeBindings()->name('episodes.downloads.')->middleware(['signed'])->group(function () {
        Route::get('/video', [DownloadsController::class, 'downloadVideo'])->name('video');
        Route::get('/file', [DownloadsController::class, 'downloadFile'])->name('file');
    });



   Route::get('/{course:slug}/{episode:slug}' , [EpisodesController::class ,'show'])->name('episodes.show');
   //Route::get('/{course:slug}' , [CoursesController::class ,'show'])->name('show');
   Route::get('/' , [CoursesController::class ,'index'])->name('index');
});
