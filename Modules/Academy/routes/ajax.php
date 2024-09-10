<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Ajax\Client\Episodes\SaveUserTimesController;

Route::prefix('courses')->name('courses.')->group(function (){
    Route::get('/{course:slug}/{episode:slug}/time', [SaveUserTimesController::class, 'saveTime'])->scopeBindings()->name('episodes.saveTime');

});
