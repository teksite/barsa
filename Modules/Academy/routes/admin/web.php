<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Web\Admin\Accessibilty\GroupsRolesController;
use Modules\Academy\Http\Controllers\Web\Admin\Accessibilty\RolesController;
use Modules\Academy\Http\Controllers\Web\Admin\Accessibilty\UsersController;
use Modules\Academy\Http\Controllers\Web\Admin\Courses\CoursesController;
use Modules\Academy\Http\Controllers\Web\Admin\Courses\EpisodesController as CoursesEpisodesController;
use Modules\Academy\Http\Controllers\Web\Admin\Episodes\EpisodesController;
use Modules\Academy\Http\Controllers\Web\Admin\Episodes\EpisodesTrashController;
use Modules\Academy\Http\Controllers\Web\Admin\Groups\GroupsController;

Route::prefix('courses/accessibility')->name('courses.')->group(function () {
    Route::resource('groups', GroupsController::class);
    Route::resource('users', UsersController::class)->only(['index','edit','update']);
    Route::resource('roles', RolesController::class)->only(['index','edit','update']);

});


Route::resource('courses.episodes', CoursesEpisodesController::class)->scoped();
Route::resource('courses', CoursesController::class);
Route::trashResource('episodes', EpisodesTrashController::class);
Route::resource('episodes', EpisodesController::class);

