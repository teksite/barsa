<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth\RolesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth\UsersController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\CourseGroups\GroupsController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses\CoursesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses\CoursesTrashController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses\EpisodesController as CourseEpisodesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Episodes\EpisodesController;
use Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Episodes\EpisodesTrashController;


Route::prefix('academy')->name('academy.')->group(function () {
    Route::resource('groups', GroupsController::class);

    Route::trashResource('courses', CoursesTrashController::class);
    Route::resource('courses', CoursesController::class);

    Route::resource('users', UsersController::class)->only(['index', 'edit', 'update']);
    Route::resource('roles', RolesController::class)->only(['index', 'edit', 'update']);


    Route::resource('courses.episodes', CourseEpisodesController::class)->scoped();
    Route::resource('episodes', EpisodesController::class)->scoped();
    Route::trashResource('episodes', EpisodesTrashController::class);

});
