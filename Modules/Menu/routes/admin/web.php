<?php


use Illuminate\Support\Facades\Route;
use Modules\Menu\Http\Controllers\Web\Admin\Menus\MenuItemsController;
use Modules\Menu\Http\Controllers\Web\Admin\Menus\MenusController;

Route::prefix('appearance')->name('appearance.')->group(function () {

    Route::prefix('menus')->name('menus.items.')->scopeBindings()->group(function (){
        Route::get('{menu}/items', [MenuItemsController::class, 'index'])->scopeBindings()->name('index');
        Route::post('{menu}/items', [MenuItemsController::class, 'store'])->scopeBindings()->name('store');
        Route::patch('{menu}/items', [MenuItemsController::class, 'update'])->scopeBindings()->name('update');
    });

    Route::resource('menus', MenusController::class);
});
