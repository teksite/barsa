<?php

namespace Lareon\Modules\Service\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Teksite\Authorize\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::query()->insert([

            /* Services */
            [
                'title'=>'admin.service.read',
                'description'=>'have access to read one or all services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.create',
                'description'=>'have access to create a new service (in the admin panel)',
            ],
            [
                'title'=>'admin.service.edit',
                'description'=>'have access to edit services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.delete',
                'description'=>'have access to delete services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.trash',
                'description'=>'have access to delete services from database (in the admin panel)',
            ],

            /* Services */
            [
                'title'=>'admin.service.price.read',
                'description'=>'have access to read one or all price of services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.price.create',
                'description'=>'have access to create a new price of a service (in the admin panel)',
            ],
            [
                'title'=>'admin.service.price.edit',
                'description'=>'have access to edit price of a services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.price.delete',
                'description'=>'have access to delete price of a services (in the admin panel)',
            ],
            [
                'title'=>'admin.service.price.trash',
                'description'=>'have access to delete services from database (in the admin panel)',
            ],
        ]);
    }
}
