<?php

use Illuminate\Support\Facades\Route;
use Modules\Academy\Http\Controllers\Ajax\Client\Episodes\SaveTimeController;

Route::post('/courses/save-time', [SaveTimeController::class, 'update'])->name('courses.episodes.time');
