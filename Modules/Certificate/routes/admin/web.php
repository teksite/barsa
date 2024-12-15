<?php

use Illuminate\Support\Facades\Route;
use Modules\Certificate\Http\Controllers\Web\Admin\Certificates\CertificatesController;
use Modules\Certificate\Http\Controllers\Web\Admin\Certificates\CertificatesTrashController;
use Modules\Certificate\Http\Controllers\Web\Admin\Groups\GroupsController;


Route::prefix('/certificates')->name('certificates.')->group(function (){
    Route::resource('groups', GroupsController::class);
});

Route::trashResource('certificates', CertificatesTrashController::class);
Route::resource('certificates', CertificatesController::class);
