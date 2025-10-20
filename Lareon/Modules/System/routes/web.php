<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\System\App\Http\Controllers\Web\Client\Softwares\SoftwareController;
use Lareon\Modules\System\App\Http\Controllers\Web\Client\Solutions\SolutionsController;


Route::prefix('solutions/{solution:slug}')->name('solutions.')->group(function (){
    Route::get('/{software:slug}', [SoftwareController::class ,'show'])->name('software.show');
    Route::get('/', [SolutionsController::class ,'show'])->name('show');
});

//Route::prefix('barsa-system-builder')->name('platforms.pages.')->group(function () {
//    Route::get('/', [PagesController::class, 'index'])->name('index');
//    Route::get('/{page:slug}', [PagesController::class, 'show'])->name('show');
//});
