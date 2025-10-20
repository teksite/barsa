<?php

use Illuminate\Support\Facades\Route;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Platform\PlatformPagesController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Software\SoftwareController;
use Lareon\Modules\System\App\Http\Controllers\Web\Admin\Solutions\SolutionsController;
use Lareon\Modules\System\App\Models\SoftwareGroup;


Route::name('system.')->group(function () {
    Route::resource('platformPages', PlatformPagesController::class)->parameters(['platformPages' => 'page']);
    Route::resource('solutions.software', SoftwareController::class)->scoped();
    Route::resource('solutions.groups', SoftwareGroup::class)->scoped();
    Route::resource('solutions', SolutionsController::class);
});
