<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\Web\Admin\Appearance\IconsController;
use Modules\Main\Http\Controllers\Web\Admin\Authorization\PermissionsController;
use Modules\Main\Http\Controllers\Web\Admin\Authorization\RolesController;
use Modules\Main\Http\Controllers\Web\Admin\Filemanager\FileManagerController;
use Modules\Main\Http\Controllers\Web\Admin\MainController;
use Modules\Main\Http\Controllers\Web\Admin\Seo\GeneralSeoController;
use Modules\Main\Http\Controllers\Web\Admin\Seo\RobotDotTxtController;
use Modules\Main\Http\Controllers\Web\Admin\Seo\SitemapController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\CachesController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\DatabaseBackupController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\HtAccessFileController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\InformationController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\ModulesController;
use Modules\Main\Http\Controllers\Web\Admin\Settings\SettingsController;
use Modules\Main\Http\Controllers\Web\Admin\Tags\TagsController;
use Modules\Main\Http\Controllers\Web\Admin\Users\UsersController;


Route::get('/', [MainController::class, 'index'])->name('index');

Route::resource('users', UsersController::class);

Route::resource('tags', TagsController::class);

Route::prefix('appearance')->name('appearance.')->group(function () {
    Route::get('/icons', [IconsController::class, 'index'])->name('icons.index');
    Route::get('/file-manager', [FileManagerController::class, 'index'])->name('file-manager.index');
});

Route::prefix('settings')->name('settings.')->middleware('can:app-setting')->group(function () {
    Route::get('information', [InformationController::class, 'index'])->name('info');

    Route::get('/', [SettingsController::class, 'edit'])->name('edit');
    Route::patch('/', [SettingsController::class, 'update'])->name('update');
    Route::post('/reset-site', [SettingsController::class, 'resetSite'])->name('resetSite');

    Route::prefix('caches')->name('caches.')->group(function () {
        Route::get('/', [CachesController::class, 'index'])->name('index');
        Route::post('/', [CachesController::class, 'save'])->name('save');
        Route::delete('/', [CachesController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('backups')->name('backups.')->group(function () {
        Route::get('/', [DatabaseBackupController::class, 'index'])->name('index');
        Route::get('/export', [DatabaseBackupController::class, 'export'])->name('export');
    });

});

Route::prefix('settings/modules')->name('modules.')->group(function () {
    Route::get('/', [ModulesController::class, 'index'])->name('index');
    Route::patch('/{module}/enable', [ModulesController::class, 'enable'])->name('enable');
    Route::patch('/{module}/disable', [ModulesController::class, 'disable'])->name('disable');
    Route::delete('/{module}/destroy', [ModulesController::class, 'delete'])->name('destroy');
    Route::delete('/{module}/wipe', [ModulesController::class, 'wipe'])->name('wipe');

});
Route::prefix('settings/htaccess')->name('settings.htaccess.')->group(function () {
    Route::get('/', [HtAccessFileController::class, 'edit'])->name('edit');
    Route::patch('/', [HtAccessFileController::class, 'update'])->name('update');


});

Route::prefix('authorization')->group(function () {
    Route::resource('roles', RolesController::class);
    Route::resource('permissions', PermissionsController::class);
});

Route::prefix('seo')->name('seo.')->group(function () {
    Route::prefix('robot_txt')->name('robot.')->group(function () {
        Route::get('/', [RobotDotTxtController::class, 'edit'])->name('edit');
        Route::patch('/', [RobotDotTxtController::class, 'update'])->name('update');
    });

    Route::prefix('general')->name('general.')->group(function () {
        Route::get('/', [GeneralSeoController::class, 'edit'])->name('edit');
        Route::patch('/', [GeneralSeoController::class, 'update'])->name('update');
    });

    Route::prefix('sitemap')->name('sitemap.')->group(function () {
        Route::get('/', [SitemapController::class, 'index'])->name('index');
        Route::patch('/', [SitemapController::class, 'generate'])->name('generate');
    });


});

