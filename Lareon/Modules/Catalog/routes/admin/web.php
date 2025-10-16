<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Catalog\App\Http\Controllers\Web\Admin\Catalogs\CatalogsController;
use Lareon\Modules\Catalog\App\Http\Controllers\Web\Admin\Catalogs\TrashCatalogsController;


Route::trashResource('catalogs', TrashCatalogsController::class);
Route::resource('catalogs', CatalogsController::class);
