<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\Web\Admin\Attributes\AttributesController;
use Modules\Customer\Http\Controllers\Web\Admin\Attributes\AttributesValuesController;
use Modules\Customer\Http\Controllers\Web\Admin\Customers\CustomersController;

Route::prefix('customers')->name('customers.')->group(function (){
    Route::resource('attributes', AttributesController::class);
    Route::resource('attributes.values', AttributesValuesController::class)->scoped();
});

Route::resource('customers', CustomersController::class);
