<?php

namespace Lareon\Modules\System\Database\Seeders;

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

            /* categories */
            [
                'title'=>'admin.software.read',
                'description'=>'have access to read one or all software (in the admin panel)',
            ],
            [
                'title'=>'admin.software.create',
                'description'=>'have access to create a new software (in the admin panel)',
            ],
            [
                'title'=>'admin.software.edit',
                'description'=>'have access to edit software (in the admin panel)',
            ],
            [
                'title'=>'admin.software.delete',
                'description'=>'have access to delete software (in the admin panel)',
            ],
        ]);
    }
}
