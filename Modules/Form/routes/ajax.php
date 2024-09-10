<?php


use Illuminate\Support\Facades\Route;
use Modules\Form\Http\Controllers\Ajax\Client\FormRegistrationController;

Route::middleware(['throttle:5,1'])->group(function (){
    Route::post('/form/store', [FormRegistrationController::class,'store'])->name('form.store');
});
