<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Ajax\Panel\Uploader\UploaderController;

Route::post("upload-file", [UploaderController::class ,'upload'])->name("upload-file");
