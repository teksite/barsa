<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Certificates\CertificatesController;
use Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Certificates\CertificatesTrashController;
use Lareon\Modules\Certificate\App\Http\Controllers\Web\Admin\Groups\CertificateGroupsController;



Route::prefix('/certificates')->name('certificates.')->group(function (){
    Route::resource('groups', CertificateGroupsController::class);
});

Route::trashResource('certificates', CertificatesTrashController::class);
Route::resource('certificates', CertificatesController::class);
