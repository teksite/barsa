<?php

namespace Lareon\Modules\Employment\Database\Seeders;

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

            /* Job Opportunities */
            [
                'title' => 'admin.vacancy.read',
                'description' => 'have access to read one or all vacancies (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.create',
                'description' => 'have access to create a new vacancy (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.edit',
                'description' => 'have access to edit vacancies (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.delete',
                'description' => 'have access to delete vacancies (in the admin panel)',
            ],
            [
                'title'=>'admin.vacancy.trash',
                'description'=>'have access to delete vacancies from database (in the admin panel)',
            ],

            /* Job Applications */
            [
                'title' => 'admin.vacancy.application.read',
                'description' => 'have access to read one or all job applications (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.application.create',
                'description' => 'have access to accept job applications (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.application.edit',
                'description' => 'have access to reject job applications (in the admin panel)',
            ],
            [
                'title' => 'admin.vacancy.application.delete',
                'description' => 'have access to delete job applications (in the admin panel)',
            ],
            [
                'title'=>'admin.vacancy.application.trash',
                'description'=>'have access to delete vacancy application from database (in the admin panel)',
            ],

        ]);
    }
}
