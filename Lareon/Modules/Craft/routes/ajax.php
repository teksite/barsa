<?php

use Lareon\Modules\Craft\App\Http\Controllers\Ajax\Client\Portfolios\PortfoliosController;

Route::get('/portfolios/get/{id}', [PortfoliosController::class,'get']);
Route::get('/portfolios/get', [PortfoliosController::class,'getMore']);
