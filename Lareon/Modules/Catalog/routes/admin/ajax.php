<?php


use Illuminate\Support\Facades\Route;
use Lareon\Modules\Catalog\App\Http\Controllers\Ajax\Admin\Catalogs\CatalogsController;

Route::post('catalogs/get', [CatalogsController::class, 'index'])->name('catalogs.get');
