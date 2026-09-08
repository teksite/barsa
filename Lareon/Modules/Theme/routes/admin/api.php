<?php


use Illuminate\Support\Facades\Route;
use Lareon\Modules\Theme\App\Http\Controllers\Api\V1\Admin\Users\UsersController;

Route::patch('users/{user:email}',[UsersController::class ,'update'])->name('users.update');
Route::post('users',[UsersController::class ,'store'])->name('users.store');
