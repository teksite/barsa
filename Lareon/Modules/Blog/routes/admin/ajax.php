<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Annotations\AnnotationsController;
use Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Categories\CategoriesController;


Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('categories', [CategoriesController::class , 'get'])->name('categories.get');

    Route::get('annotations', [AnnotationsController::class , 'get'])->name('annotations.get');
});

