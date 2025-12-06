<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Lareon\Modules\Theme\App\Http\Controllers\Api\Sources\TinakFormController;
use Teksite\Handler\Actions\ServiceWrapper;

Route::post('/tinak-to-sakoo', [TinakFormController::class, 'send']);
