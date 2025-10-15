<?php

namespace Lareon\Modules\Craft\App\Providers;

use Illuminate\Support\ServiceProvider;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Skill\App\Models\Skill;

class CraftServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
       $this->app->register(EventServiceProvider::class);
       // $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
         $this->registerCommands();
         $this->registerCommandSchedules();
         $this->registerRelations();
    }


    /**
         * Register commands in the format of Command::class
         */
        protected function registerCommands(): void
        {
            // $this->commands([]);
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
    public function registerRelations(): void
    {
        User::resolveRelationUsing('portfolios', function (User $user) {
            return $user->hasMany(Portfolio::class,'user_id');
        });
    }
}
