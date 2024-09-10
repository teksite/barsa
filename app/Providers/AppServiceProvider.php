<?php

namespace App\Providers;

use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\ServiceProvider;
use Modules\Main\Models\Permission;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->gatesDefinitions();

        $this->customRoutes();

    }

    /**
     * @return void
     */
    public function gatesDefinitions(): void
    {
        if (Schema::hasTable('permissions') && Schema::hasTable('roles')) {
            if (!cache()->has('allPermissionsGates')) cache()->forever('allPermissionsGates', Permission::query()->pluck('title'));
            $permissions = Permission::query()->pluck('title');//cache()->get('allPermissionsGates');
            foreach ($permissions as $permissionTitle) {
                Gate::define($permissionTitle, function ($user) use ($permissionTitle) {
                    return $user->hasPermission($permissionTitle);
                });
            }
        }
    }

    /**
     * @return void
     */
    public function customRoutes(): void
    {
        Route::macro('trashResource', function ($name, $controller, $options = []) {
            Route::group($options, function () use ($name, $controller) {
                Route::get("/$name/trash", $controller . '@index')->name("$name.trash.index");
                Route::patch("/$name/trash/{id}", $controller . '@undo')->name("$name.trash.undo");
                Route::delete("/$name/trash/{id}", $controller . '@prune')->name("$name.trash.prune");
                Route::patch("/$name/trash", $controller . '@restore')->name("$name.trash.restore");
                Route::delete("/$name/trash", $controller . '@flush')->name("$name.trash.flush");
            });
        });
    }
}

