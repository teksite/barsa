<?php

use Illuminate\Support\Facades\Route;
use Modules\Form\Http\Controllers\Web\Client\Receives\ReceivesController;

Route::middleware(['throttle:5,1'])->group(function (){
    Route::post('/form/store', [ReceivesController::class,'store'])->name('form.store');
});
