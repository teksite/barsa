<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\Team\App\Http\Controllers\Web\Admin\Teams\TeamsController;

Route::resource('teams', TeamsController::class);
