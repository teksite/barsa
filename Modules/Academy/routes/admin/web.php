<?php


use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Web\Admin\Authorization\RolesController;
use Modules\Academy\Http\Controllers\Web\Admin\Authorization\UsersController;
use Modules\Academy\Http\Controllers\Web\Admin\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Web\Admin\Courses\EpisodesController as CoursesEpisodesController;
use Modules\Academy\Http\Controllers\Web\Admin\Courses\CoursesTrashController;
use Modules\Academy\Http\Controllers\Web\Admin\Groups\GroupsController;
use Modules\Academy\Http\Controllers\Web\Admin\Episodes\EpisodesController;
use Modules\Academy\Http\Controllers\Web\Admin\Episodes\EpisodesTrashController;

Route::prefix('academy')->name('academy.')->group(function () {
    Route::resource('groups', GroupsController::class);

    Route::trashResource('courses', CoursesTrashController::class);
    Route::resource('courses', CoursesController::class);

    Route::resource('users', UsersController::class)->only(['index', 'edit', 'update']);
    Route::resource('roles', RolesController::class)->only(['index', 'edit', 'update']);


    Route::resource('courses.episodes', CoursesEpisodesController::class)->scoped();
    Route::trashResource('episodes', EpisodesTrashController::class);
    Route::prefix('episodes')->name('episodes.')->group(function () {
        Route::get('/', [EpisodesController::class, 'index'])->name('index');
        Route::get('/{episode}', [EpisodesController::class, 'edit'])->name('edit');
        Route::patch('/{episode}', [EpisodesController::class, 'update'])->name('update');
        Route::delete('/{episode}', [EpisodesController::class, 'update'])->name('destroy');
    });
    Route::delete('episodes/{episode}', [EpisodesController::class, 'destroy'])->name('episodes.destroy');

});
