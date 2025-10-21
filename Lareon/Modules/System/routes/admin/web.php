<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Platform\PlatformPagesController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Software\SoftwareController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\SoftwareGroup\SoftwareGroupsController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Solutions\SolutionsController;


Route::name('system.')->prefix('system')->group(function () {
    Route::resource('solutions.software', SoftwareController::class)->scoped();
    Route::resource('solutions.groups', SoftwareGroupsController::class)->scoped();
    Route::resource('solutions', SolutionsController::class);
});

Route::name('platform.')->prefix('platform')->group(function () {
    Route::resource('pages', PlatformPagesController::class);
});
