<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Platform\PlatformPagesController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Software\SoftwareController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\SoftwareGroup\SoftwareGroupsController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Solutions\SolutionsController;


Route::name('system.')->group(function () {
//    Route::resource('platformPages', PlatformPagesController::class)->parameters(['platformPages' => 'page']);
    Route::resource('solutions.software', SoftwareController::class)->scoped();
    Route::resource('solutions.groups', SoftwareGroupsController::class)->scoped();
    Route::resource('solutions', SolutionsController::class);
});
