<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use Nwidart\Modules\Support\Config\GenerateConfigReader;

class RefreshApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'reset all tables then migrate, seed and restore data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $progressbar = $this->output->createProgressBar();
        $progressbar->start();

        $progressbar->advance(1);
        Artisan::call('migrate:reset');
        $this->info('migrations are reset successfully!');

        $progressbar->advance(1);
        Artisan::call('migrate');
        $this->info('migrations are refreshed successfully!');

        $progressbar->advance(1);
        Artisan::call("module:seed Main");
        $this->info('modules seeds are refreshed successfully!');

        $progressbar->advance(1);
        if ($this->confirm('Do you want to make a super admin user?', true)) {
            $this->call('make:superadmin');
        }

        $progressbar->advance(1);
        Artisan::call('db:seed');
        $this->info('seeds are refreshed successfully!');



        $progressbar->advance(1);
        $db = [
            'username' => env('DB_USERNAME'),
            'password' => env('DB_PASSWORD'),
            'host' => env('DB_HOST'),
            'database' => env('DB_DATABASE')
        ];
        if(is_dir(storage_path('data/mysql/'))) {
            $files = array_diff(scandir(storage_path('data/mysql/')), array('..', '.'));
            foreach ($files as $file) {
                $this->info('restoring: ' . $file . ' !');

                $sql = storage_path('data/mysql/' . $file);

                exec("mysql --user={$db['username']} --password={$db['password']} --host={$db['host']} --database {$db['database']} < $sql");
                $progressbar->advance(1);

            }
        }

        $this->info('basic and backup data is restored');


        $progressbar->advance(1);
        Artisan::call('config:clear');
        $this->info('configs are cleared successfully!');

        $progressbar->advance(1);
        Artisan::call('route:clear');
        $this->info('routes are cleared successfully!');

//        $progressbar->advance(1);
//        Artisan::call('view:clear');
//        $this->info('views are cleared successfully!');

        $progressbar->advance(1);
        Artisan::call('cache:clear');
        $this->info('caches are cleared successful!');

        $progressbar->advance(1);

        $progressbar->finish();
        $this->newLine();
        $this->info('*** The site is refreshed successfully :)' );
    }



}
