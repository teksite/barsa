<?php

namespace Modules\Main\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Nwidart\Modules\Facades\Module;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')->group(module_path('Main', '/routes/web.php'));

        $this->mapWebRoute();
        $this->mapAuthWebRoute();
        $this->mapAdminWebRoute();
        $this->mapPanelWebRoute();
    }


    protected function mapApiRoutes(): void
    {
        Route::middleware('api')->prefix('api')->name('api.')->group(module_path('Main', '/routes/api.php'));
        $this->mapAdminApiRoute();

    }


    protected function mapWebRoute(): void
    {
        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $ajaxRouteFile=$modulePath."/routes/ajax.php";
            if(file_exists($ajaxRouteFile)){
                Route::middleware(['web'])
                    ->name('ajax.')
                    ->prefix('ajax')
                    ->group(module_path($moduleName, '/routes/ajax.php'));
            }
        }
    }

    protected function mapAuthWebRoute(): void
    {
        $authnPrefix = config('sitesetting.auth_prefix');
        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $authRouteFile=$modulePath."/routes/auth/web.php";
            if(file_exists($authRouteFile)){
                Route::prefix($authnPrefix)
                    ->middleware(['web'])
                    ->name('auth.')
                    ->group(module_path($moduleName, '/routes/auth/web.php'));
            }

            $authAjaxRouteFile=$modulePath."/routes/auth/ajax.php";
            if(file_exists($authAjaxRouteFile)){
                Route::prefix($authAjaxRouteFile.'/auth/ajax/')
                    ->middleware(['web'])
                    ->name('auth.ajax.')
                    ->group(module_path($moduleName, '/routes/auth/ajax.php'));
            }
        }
    }
    protected function mapAdminWebRoute(): void
    {
        $adminPrefix = config('sitesetting.admin_prefix');
        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $adminRouteFile=$modulePath."/routes/admin/web.php";
            if(file_exists($adminRouteFile)){
                Route::prefix($adminPrefix)
                    ->middleware(['web', 'auth','verified', 'can:admin','auth.session'])
                    ->name('admin.')
                    ->group(module_path($moduleName, '/routes/admin/web.php'));
            }

            $ajaxAdminRouteFile=$modulePath."/routes/admin/ajax.php";
            if(file_exists($ajaxAdminRouteFile)){
                Route::prefix($adminPrefix.'/ajax/')
                    ->middleware(['web', 'auth','verified', 'can:admin','auth.session'])
                    ->name('admin.ajax.')
                    ->group(module_path($moduleName, '/routes/admin/ajax.php'));
            }
        }
    }

    protected function mapPanelWebRoute(): void
    {
        $panelPrefix = config('sitesetting.panel_prefix');
        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $panelRouteFile=$modulePath."/routes/panel/web.php";
            if(file_exists($panelRouteFile)){
                Route::prefix($panelPrefix)
                    ->middleware(['web', 'auth','verified', 'can:client-panel' ,'auth.session'])
                    ->name('panel.')
                    ->group(module_path($moduleName, '/routes/panel/web.php'));
            }

            $panelAjaxRouteFile=$modulePath."/routes/panel/ajax.php";
            if(file_exists($panelAjaxRouteFile)){
                Route::prefix($panelPrefix.'/ajax/')
                    ->middleware(['web', 'auth','verified', 'can:client-panel' ,'auth.session'])
                    ->name('panel.ajax.')
                    ->group(module_path($moduleName, '/routes/panel/ajax.php'));
            }
        }
    }


    protected function mapAdminApiRoute(): void
    {
        $adminPrefix = config('sitesetting.admin_prefix');
        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $adminRouteFile=$modulePath."/routes/admin/api.php";
            if(file_exists($adminRouteFile)){
                Route::prefix('api/'.$adminPrefix)
                    ->middleware(['api'])
                    ->name('api.admin.')
                    ->group(module_path($moduleName, '/routes/admin/api.php'));
            }

            $ajaxAdminRouteFile=$modulePath."/routes/admin/ajax.php";
            if(file_exists($ajaxAdminRouteFile)){
                Route::prefix($adminPrefix.'/ajax/')
                    ->middleware(['web', 'auth','verified', 'can:admin','auth.session'])
                    ->name('admin.ajax.')
                    ->group(module_path($moduleName, '/routes/admin/ajax.php'));
            }
        }
    }
}
