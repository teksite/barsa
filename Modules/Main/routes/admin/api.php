<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Api\Admin\Users\UsersController;


Route::apiResource('users', UsersController::class);


