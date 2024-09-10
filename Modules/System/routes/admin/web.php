<?php


use Illuminate\Support\Facades\Route;
use Modules\System\Http\Controllers\Web\Admin\PlatformPages\PlatformsPagesController;
use Modules\System\Http\Controllers\Web\Admin\Software\SoftwareController;
use Modules\System\Http\Controllers\Web\Admin\SoftwareGroups\GroupsController;
use Modules\System\Http\Controllers\Web\Admin\Solutions\SolutionsController;


Route::resource('solutions.software', SoftwareController::class)->scoped();
Route::resource('solutions.groups', GroupsController::class)->scoped();
Route::resource('solutions', SolutionsController::class);
Route::prefix('platforms')->name('platforms.')->group(function () {
    Route::resource('platformPages', PlatformsPagesController::class)->parameters(['platformPages' => 'page']);

});
/*
 Route::resource('solutions.software', SoftwareController::class)->scoped();

Route::prefix('platforms')->name('platforms.')->group(function(){
    Route::resource('platformPages', PagesController::class);
});
*/



