<?php

namespace Lareon\Modules\Catalog\Database\Seeders;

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


            /* catalogs */
            [
                'title'=>'admin.catalog.read',
                'description'=>'have access to read one or all catalogs (in the admin panel)',
            ],
            [
                'title'=>'admin.catalog.create',
                'description'=>'have access to create a new catalog (in the admin panel)',
            ],
            [
                'title'=>'admin.catalog.edit',
                'description'=>'have access to edit catalogs (in the admin panel)',
            ],
            [
                'title'=>'admin.catalog.delete',
                'description'=>'have access to delete catalogs (in the admin panel)',
            ],
            [
                'title'=>'admin.catalog.trash',
                'description'=>'have access to delete catalogs from database (in the admin panel)',
            ],
        ]);
    }
}
