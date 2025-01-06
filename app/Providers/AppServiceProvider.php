<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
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
        $this->app->usePublicPath(base_path('public_html'));

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->gatesDefinitions();
        $this->trashResource();
        $this->dbExecutionTimeLogging();
    }
    public function gatesDefinitions(): void
    {
        if (Schema::hasTable('permissions') && Schema::hasTable('roles')) {
            if (!cache()->has('allPermissionsGates')) cache()->forever('allPermissionsGates', Permission::query()->select('title' ,'id')->get());
            $permissions = Permission::query()->select('title' ,'id')->get();//cache()->get('allPermissionsGates');
            foreach ($permissions as $permission) {
                Gate::define($permission->title, function ($user) use ($permission) {
                    return $user->hasPermission($permission->title);
                });
            }
        }
    }

    public function trashResource()
    {
        Route::macro('trashResource', function ($name, $controller, $options = []) {
            $actions = [
                'index'   => ['get', '/trash', 'index'],
                'undo'    => ['patch', '/trash/{id}', 'undo'],
                'prune'   => ['delete', '/trash/{id}', 'prune'],
                'restore' => ['patch', '/trash', 'restore'],
                'flush'   => ['delete', '/trash', 'flush'],
            ];

            Route::group($options, function () use ($name, $controller, $actions) {
                foreach ($actions as $action => [$method, $uri, $methodController]) {
                    Route::$method("$name$uri", "$controller@$methodController")->name("$name.trash.$action");
                }
            });
        });
    }

    public function dbExecutionTimeLogging()
    {
        DB::listen(function ($query) {
            $executionTime = $query->time;
            if ($executionTime > 1000) {
                $message = '';
                Log::channel('db')->warning('Slow Query Detected:', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $executionTime . ' seconds' .' @'.now()->format('Y-m-d H:i:s'),
                    'url'=>request()->url(),
                    'ip'=>request()->ip(),
                ]);
            }
        });
    }
}
