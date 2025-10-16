<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\Ajax\Admin\Customers\CustomersController;


Route::post('attributes.values', [CustomersController::class,'index'])->name('customers.get');
