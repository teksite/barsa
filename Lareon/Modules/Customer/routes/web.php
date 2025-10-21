<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Customer\App\Http\Controllers\Web\Client\Customers\CustomersController;


Route::prefix('customers')->name('customers.')->group(function (){
    Route::get('/',[CustomersController::class,'index'])->name('index');
    Route::get('/{customer:slug}',[CustomersController::class,'show'])->name('show');
});
