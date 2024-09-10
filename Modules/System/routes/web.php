<?php

use Illuminate\Support\Facades\Route;
use Modules\System\Http\Controllers\Web\Client\PlatformPages\PagesController;
use Modules\System\Http\Controllers\Web\Client\Solutions\SolutionsController;
use Modules\System\Http\Controllers\Web\Client\Solutions\SoftwareController;


Route::prefix('solutions/{solution:slug}')->name('solutions.')->group(function (){
    Route::get('/{software:slug}', [SoftwareController::class ,'show'])->name('software.show');
    Route::get('/', [SolutionsController::class ,'show'])->name('show');
});
Route::prefix('barsa-system-builder')->name('platforms.pages.')->group(function () {
    Route::get('/{page:slug}', [PagesController::class, 'show'])->name('show');
    Route::get('/', [PagesController::class, 'index'])->name('index');
});
