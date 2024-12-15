<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\Web\Admin\Attributes\AttributesTitlesController;
use Modules\Customer\Http\Controllers\Web\Admin\Attributes\AttributeValuesController;
use Modules\Customer\Http\Controllers\Web\Admin\Customers\CustomersController;
use Modules\Customer\Http\Controllers\Web\Admin\Customers\CustomersTrashController;

Route::prefix('customers')->name('customers.')->group(function (){
    Route::resource('attributes', AttributesTitlesController::class);
    Route::resource('attributes.values', AttributeValuesController::class)->scoped();
});

Route::trashResource('customers', CustomersTrashController::class);
Route::resource('customers', CustomersController::class);
