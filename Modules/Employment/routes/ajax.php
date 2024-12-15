<?php

use Illuminate\Support\Facades\Route;
use Modules\Employment\Http\Controllers\Ajax\Client\Demands\DemandsController;

Route::post('/occupation/store', [DemandsController::class, 'store'])->name('occupations.demand.store')->middleware(['throttle:3,1']);
