<?php

namespace Lareon\Modules\Team\Database\Seeders;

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

            /* Pages */
            [
                'title'=>'admin.team.read',
                'description'=>'have access to read one or all teams (in the admin panel)',
            ],
            [
                'title'=>'admin.team.create',
                'description'=>'have access to create a new team (in the admin panel)',
            ],
            [
                'title'=>'admin.team.edit',
                'description'=>'have access to edit teams (in the admin panel)',
            ],
            [
                'title'=>'admin.team.delete',
                'description'=>'have access to delete teams (in the admin panel)',
            ],
            [
                'title'=>'admin.team.trash',
                'description'=>'have access to delete teams from database (in the admin panel)',
            ],

        ]);
    }
}
