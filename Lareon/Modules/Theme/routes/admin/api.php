<?php


use Illuminate\Support\Facades\Route;
use Lareon\Modules\Theme\App\Http\Controllers\Api\V1\Admin\Users\UsersController;

Route::ApiResource('users',UsersController::class);
