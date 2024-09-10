<?php

use Illuminate\Support\Facades\Route;
use Modules\Employment\Http\Controllers\Web\Admin\Demands\DemandsController;
use Modules\Employment\Http\Controllers\Web\Admin\Opportunities\OpportunitiesController;


Route::prefix('occupations')->name('occupations.')->group(function () {
    Route::resource('demands', DemandsController::class);
    Route::resource('opportunities', OpportunitiesController::class);
});
