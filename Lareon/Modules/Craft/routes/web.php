<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Craft\App\Http\Controllers\Web\Client\PortfoliosController;

Route::prefix('portfolios')->name('portfolios.')->group(function () {
    Route::get('/', [PortfoliosController::class,'index'])->name('index');
 //   Route::get('/create', 'PortfoliosController@create')->name('show');
});
