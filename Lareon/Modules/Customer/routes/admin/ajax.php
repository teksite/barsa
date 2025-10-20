<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Customer\App\Http\Controllers\Ajax\Admin\Customers\CustomersController;


Route::get('customers', [CustomersController::class,'get'])->name('customers.get');
