<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Craft\App\Http\Controllers\Web\Admin\PortfolioGroups\GroupsController;
use Lareon\Modules\Craft\App\Http\Controllers\Web\Admin\PortfolioGroups\PortfoliosController;

Route::prefix('craft')->name('craft.')->group(function () {
    Route::resource('groups', GroupsController::class);
    Route::resource('groups.portfolios', PortfoliosController::class)->scoped();
});
