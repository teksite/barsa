<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\Web\Admin\Catalogs\CatalogsController;
use Modules\Catalog\Http\Controllers\Web\Admin\Catalogs\CatalogsTrashController;


Route::trashResource('catalogs', CatalogsTrashController::class);
Route::resource('catalogs', CatalogsController::class);
