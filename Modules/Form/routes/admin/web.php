<?php

use Illuminate\Support\Facades\Route;
use Modules\Form\Http\Controllers\Web\Admin\Analytics\AnalyticsController;
use Modules\Form\Http\Controllers\Web\Admin\Exports\ExportController;
use Modules\Form\Http\Controllers\Web\Admin\Forms\FormsController;
use Modules\Form\Http\Controllers\Web\Admin\Forms\FormReceivesController;
use Modules\Form\Http\Controllers\Web\Admin\Receives\ReceivesController;
use Modules\Form\Http\Controllers\Web\Admin\Forms\FormsReceivesTrashController;
use Modules\Form\Http\Controllers\Web\Admin\Receives\ReceivesTrashController;

Route::prefix('forms')->name('forms.')->group(function () {

    Route::get('analytics', [AnalyticsController::class, 'show'])->name('analytics.show');

    Route::prefix('{form}')->group(function () {
        Route::trashResource('receives', FormsReceivesTrashController::class);
    })->scopeBindings();

    Route::name('all.')->group(function () {
        Route::trashResource('receives', ReceivesTrashController::class);
        Route::resource('receives', ReceivesController::class)->parameter('receives', 'receive');
    });
});

Route::resource('forms.receives', FormReceivesController::class)->parameter('receives', 'receive')->scoped();
Route::prefix('forms/export')->name('forms.receives.export.')->group(function () {
    Route::get('/', [ExportController::class, 'index'])->name('index');
    Route::get('/execute', [ExportController::class, 'export'])->name('execute');
});

Route::resource('forms', FormsController::class);
