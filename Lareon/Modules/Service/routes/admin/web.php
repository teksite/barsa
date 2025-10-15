<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Service\App\Http\Controllers\Web\Admin\Service\ServicesController;
use Lareon\Modules\Service\App\Http\Controllers\Web\Admin\Service\ServicesTrashController;

Route::trashResource('services', ServicesTrashController::class);
Route::resource('services', ServicesController::class);
