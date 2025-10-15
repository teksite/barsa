<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Craft\App\Http\Controllers\Web\Panel\Portfolios\PortfoliosController;


Route::prefix('craft')->name('craft.')->group(function () {
    Route::resource('portfolios', PortfoliosController::class);
});
