<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth\RolesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth\UsersController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\CourseGroups\GroupsController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses\CoursesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses\CoursesTrashController;


Route::prefix('academy')->name('academy.')->group(function () {
    Route::resource('groups', GroupsController::class);

    Route::trashResource('courses', CoursesTrashController::class);
    Route::resource('courses', CoursesController::class);
//
//    Route::resource('users', UsersController::class)->only(['index', 'edit', 'update']);
//    Route::resource('roles', RolesController::class)->only(['index', 'edit', 'update']);


//    Route::resource('courses.episodes', CoursesEpisodesController::class)->scoped();
//    Route::trashResource('episodes', EpisodesTrashController::class);
//    Route::prefix('episodes')->name('episodes.')->group(function () {
//        Route::get('/', [EpisodesController::class, 'index'])->name('index');
//        Route::get('/{episode}', [EpisodesController::class, 'edit'])->name('edit');
//        Route::patch('/{episode}', [EpisodesController::class, 'update'])->name('update');
//        Route::delete('/{episode}', [EpisodesController::class, 'update'])->name('destroy');
//    });
//    Route::delete('episodes/{episode}', [EpisodesController::class, 'destroy'])->name('episodes.destroy');

});
