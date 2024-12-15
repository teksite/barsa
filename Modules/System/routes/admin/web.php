<?php

use Illuminate\Support\Facades\Route;
use Modules\System\Http\Controllers\Web\Admin\Platform\PagesController;
use Modules\System\Http\Controllers\Web\Admin\Software\SoftwareController;
use Modules\System\Http\Controllers\Web\Admin\SolutionGroups\GroupsController;
use Modules\System\Http\Controllers\Web\Admin\Solutions\SolutionsController;



Route::resource('platformPages', PagesController::class)->parameters(['platformPages' => 'page']);
Route::resource('solutions.software', SoftwareController::class)->scoped();
Route::resource('solutions.groups', GroupsController::class)->scoped();
Route::resource('solutions', SolutionsController::class);
