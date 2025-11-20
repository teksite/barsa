<?php

namespace Lareon\Modules\Comment\App\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use Lareon\CMS\App\Models\User;
use Lareon\CMS\App\Services\ModuleDashboardData;
use Lareon\Modules\Comment\App\Models\Comment;

class CommentServiceProvider extends ServiceProvider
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
            $this->app->booted(function () {
                $schedule = $this->app->make(Schedule::class);
                $schedule->command('comment:clear')->dailyAt('03:00');
            });
        }

        protected function bootSharedData(): void
        {
            ModuleDashboardData::add('comment', function () {
                return [
                    'title'=>__('comments'),
                    'count'=>Comment::where('confirmed', false)->count(),
                    'link'=>route('admin.comments.index'),
                    'icon'=>'comment'
                ];
            });
        }
}
