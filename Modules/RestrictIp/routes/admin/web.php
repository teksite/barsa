<?php

use Illuminate\Support\Facades\Route;
use Modules\RestrictIp\Http\Controllers\Web\Admin\Ips\RestrictIpsController;

Route::resource('blockedips', RestrictIpsController::class);
