<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Employment\App\Http\Controllers\Ajax\Client\Applications\ApplicationsController;

Route::post('/occupation/store', [ApplicationsController::class, 'store'])->name('occupations.demand.store')->middleware(['throttle:3,1']);
