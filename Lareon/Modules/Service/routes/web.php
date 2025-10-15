<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Service\App\Http\Controllers\Web\Client\Service\ServicesController;

Route::prefix('services')->name('services.')->group(callback: function (){
    Route::get('/', [ServicesController::class,'index'])->name('index');
    Route::get('/{service:slug}', [ServicesController::class,'show'])->name('show');
});
