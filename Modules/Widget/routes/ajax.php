<?php

use Illuminate\Support\Facades\Route;
use Modules\Widget\Http\Controllers\Ajax\Widgets\WidgetsController;

Route::post('widgets/parser' ,[WidgetsController::class, 'parser'])->name('widgets.parser');
