<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Annotations\AnnotationsController;
use Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Categories\CategoriesController;
use Lareon\Modules\Blog\App\Http\Controllers\Ajax\Admin\Posts\PostsController;


Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('categories', [CategoriesController::class , 'get'])->name('categories.get');
    Route::get('posts', [PostsController::class , 'get'])->name('posts.get');

    Route::get('annotations', [AnnotationsController::class , 'get'])->name('annotations.get');
});

