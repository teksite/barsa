<?php

use Illuminate\Support\Facades\Route;
use Modules\Documentary\Http\Controllers\Web\Admin\Categories\CategoriesController;
use Modules\Documentary\Http\Controllers\Web\Admin\Documents\DocumentsController;

Route::prefix('documentaries')->name('documentaries.')->group(function (){
    Route::resource('categories', CategoriesController::class);

    Route::resource('documents', DocumentsController::class);
    Route::trashResource('documents', DocumentsController::class);
});

