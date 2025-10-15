<?php

namespace Lareon\Modules\Craft\Database\Seeders;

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
                'title'=>'admin.portfolio.read',
                'description'=>'have access to read one or all portfolios (in the admin panel)',
            ],
            [
                'title'=>'admin.portfolio.create',
                'description'=>'have access to create a new portfolio (in the admin panel)',
            ],
            [
                'title'=>'admin.portfolio.edit',
                'description'=>'have access to edit portfolios (in the admin panel)',
            ],
            [
                'title'=>'admin.portfolio.delete',
                'description'=>'have access to delete portfolios (in the admin panel)',
            ],
            [
                'title'=>'admin.portfolio.trash',
                'description'=>'have access to delete services from database (in the admin panel)',
            ],
            /*PANEL*/
            [
                'title'=>'panel.portfolio.read',
                'description'=>'have access to read one or all portfolios (in the panel panel)',
            ],
            [
                'title'=>'panel.portfolio.create',
                'description'=>'have access to create a new portfolio (in the panel panel)',
            ],
            [
                'title'=>'panel.portfolio.edit',
                'description'=>'have access to edit portfolios (in the panel panel)',
            ],
            [
                'title'=>'panel.portfolio.delete',
                'description'=>'have access to delete portfolios (in the panel panel)',
            ],

        ]);
    }
}
