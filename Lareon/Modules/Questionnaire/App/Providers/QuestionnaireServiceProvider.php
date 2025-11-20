<?php

namespace Lareon\Modules\Questionnaire\App\Providers;

use Illuminate\Support\ServiceProvider;
use Lareon\CMS\App\Services\ModuleDashboardData;
use Lareon\Modules\Questionnaire\App\Models\Inbox;

class QuestionnaireServiceProvider extends ServiceProvider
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
         $this->bootSharedData();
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

    protected function bootSharedData(): void
    {
        ModuleDashboardData::add('questionnaire', function () {
            return [
                'title'=>__('inboxes'),
                'count'=>Inbox::where('read_at', null)->count(),
                'link'=>route('admin.questionnaire.inboxes.index'),
                'icon'=>'inbox'
            ];
        });
    }
}
