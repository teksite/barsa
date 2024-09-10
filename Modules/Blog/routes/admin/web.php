<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\Web\Admin\Articles\ArticlesController;
use Modules\Blog\Http\Controllers\Web\Admin\Articles\ArticlesTrashController;
use Modules\Blog\Http\Controllers\Web\Admin\Categories\CategoriesController;
use Modules\Blog\Http\Controllers\Web\Admin\Posts\PostsController;
use Modules\Blog\Http\Controllers\Web\Admin\Posts\PostsTrashController;


Route::prefix('posts')->name('posts.')->group(function () {
    Route::resource('categories', CategoriesController::class);
});
Route::trashResource('posts',PostsTrashController::class);
Route::resource('posts', PostsController::class);

Route::trashResource('articles', ArticlesTrashController::class);
Route::resource('articles', ArticlesController::class);


