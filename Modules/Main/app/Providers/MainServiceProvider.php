<?php

namespace Modules\Main\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Modules\Main\Console\MakeAdministratorUser;
use Modules\Main\Console\MakeApiRequest;
use Modules\Main\Console\MakeDeleteResourceController;
use Modules\Main\Console\MakeServiceClass;
use Nwidart\Modules\Facades\Module;
use Nwidart\Modules\Json;

class MainServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Main';

    protected string $moduleNameLower = 'main';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->methods();




    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(ResponseProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
         $this->commands([
             MakeDeleteResourceController::class,
             MakeServiceClass::class,
             MakeApiRequest::class,
             MakeAdministratorUser::class,
         ]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'config/config.php') => config_path($this->moduleNameLower.'.php')], 'config');
        $this->mergeConfigFrom(module_path($this->moduleName, 'config/config.php'), $this->moduleNameLower);

        foreach (Module::all() as $module){
            $modulePath=$module->getPath();
            $moduleName=$module->getName();
            $moduleLowerName=$module->getLowerName();
            $seoConfigPath=$modulePath."/config/sitemapable.php";
            $searchConfigPath=$modulePath."/config/searchable.php";

            if(file_exists($seoConfigPath)){
                $this->mergeConfigFrom( module_path($moduleName , 'config/sitemapable.php'), "sitemapable.$moduleLowerName" );
            }
            if(file_exists($searchConfigPath)){
                $this->mergeConfigFrom( module_path($moduleName , 'config/searchable.php'), "searchable.$moduleLowerName" );
            }
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);

        $componentNamespace = str_replace('/', '\\', config('modules.namespace').'\\'.$this->moduleName.'\\'.ltrim(config('modules.paths.generator.component-class.path'), config('modules.paths.app_folder', '')));
        Blade::componentNamespace($componentNamespace, $this->moduleNameLower);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<string>
     */
    public function provides(): array
    {
        return [

        ];
    }

    /**
     * @return array<string>
     */
    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }

        return $paths;
    }


    public function methods()
    {
        Module::macro('isInstalled', function (string $moduleName) {
            return Module::find('name');
        });
        Module::macro('isEnableModule', function (string $moduleName) {
            return in_array($moduleName, array_keys(Module::getByStatus(1)));
        });
        Module::macro('isAvailable', function (string $moduleName) {
            return Module::find($moduleName) && in_array($moduleName, array_keys(Module::getByStatus(1)));
        });
        Module::macro('moduleInfo', function (string $module) {
            return (new Json(module_path($module, 'module.json')))->getAttributes();

        });
        Module::macro('getInfo', function (string $module, null|string $item = null) {
            return $this->moduleInfo($module)[$item] ?? null;
        });
        Module::macro('canDisable', function (string $module) {
            return $this->getInfo($module, 'canDisable') || is_null($this->getInfo($module, 'canDisable'));

        });
        Module::macro('canDelete', function (string $module) {
            return $this->getInfo($module, 'canDelete') == true || is_null($this->getInfo($module, 'canDelete'));

        });
        Module::macro('getMenu', function (string $place, $position , object|array|null $data=null) {
            $views = [];
            foreach (Module::all() as $module) {
                $moduleName = $module->getLowerName();
                $viewFile = "$moduleName::layouts.$place.partials.$position";
                if (View::exists($viewFile)) {
                    $views[] = view($viewFile ,compact('data'))->render();
                }
            }
            return (implode("\n", $views));
        });


    }
}
