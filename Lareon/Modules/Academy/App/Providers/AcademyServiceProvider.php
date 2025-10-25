<?php

namespace Lareon\Modules\Academy\App\Providers;

use Illuminate\Support\ServiceProvider;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Teksite\Authorize\Models\Role;

class AcademyServiceProvider extends ServiceProvider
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

    private function registerRelations(): void
    {
        Role::resolveRelationUsing('courses', function (Role $role) {
            return $role->belongsToMany(Course::class ,'academy_course_role');
        });
        Role::resolveRelationUsing('courseGroups', function (Role $role) {
            return $role->belongsToMany(CourseGroup::class ,'academy_group_role' , relatedPivotKey:'group_id');
        });





    }

}
