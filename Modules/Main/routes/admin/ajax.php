<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Ajax\Admin\Seo\SeoTypesController;
use Modules\Main\Http\Controllers\Ajax\Admin\Users\UsersController;


Route::post('users/get', [UsersController::class,'index']);

Route::post('seo/types', [SeoTypesController::class, 'get'])->name('seo.types.get');


