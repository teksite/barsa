<?php

namespace Modules\Main\Database\Seeders;

use Illuminate\Database\Seeder;
use Nwidart\Modules\Facades\Module;

class MainDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $files = [
            \Modules\Main\Database\Seeders\PermissionsSeeder::class,
            \Modules\Announcement\Database\Seeders\PermissionsSeeder::class,
            \Modules\Page\Database\Seeders\PermissionsSeeder::class,
            \Modules\Blog\Database\Seeders\PermissionsSeeder::class,
            \Modules\Comment\Database\Seeders\PermissionsSeeder::class,
            \Modules\Form\Database\Seeders\PermissionsSeeder::class,
            \Modules\Menu\Database\Seeders\PermissionsSeeder::class,
            \Modules\Newsletter\Database\Seeders\PermissionsSeeder::class,
            \Modules\Widget\Database\Seeders\PermissionsSeeder::class,
            \Modules\Customer\Database\Seeders\PermissionsSeeder::class,
            \Modules\Catalog\Database\Seeders\PermissionsSeeder::class,
            \Modules\Certificate\Database\Seeders\PermissionsSeeder::class,
            \Modules\Employment\Database\Seeders\PermissionsSeeder::class,
            \Modules\Academy\Database\Seeders\PermissionsSeeder::class,
            \Modules\System\Database\Seeders\PermissionsSeeder::class,
        ];

        foreach ($files as $file) $this->call($file);

        $this->call(RolesSeeder::class);
        $this->call(UsersSeeder::class);
        $this->call(UsersAuthorizationSeeder::class);
    }
}
