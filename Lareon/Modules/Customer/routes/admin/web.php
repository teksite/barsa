<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes\AttributesTitlesController;
use Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Attributes\AttributesValuesController;
use Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Customers\CustomersTrashController;
use Lareon\Modules\Customer\App\Http\Controllers\Web\Admin\Customers\CustomersController;


Route::prefix('customers')->name('customers.')->group(function (){
    Route::resource('attributes', AttributesTitlesController::class);
    Route::resource('attributes.values', AttributesValuesController::class)->scoped();
});

Route::trashResource('customers', CustomersTrashController::class);
Route::resource('customers', CustomersController::class);
