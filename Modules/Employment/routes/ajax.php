<?php


use Illuminate\Support\Facades\Route;
use Modules\Employment\Http\Controllers\Ajax\Client\Demands\JobDemandsController;


Route::post('/occupation/store', [JobDemandsController::class, 'store'])->name('occupations.demand.store')->middleware(['throttle:3,1']);
