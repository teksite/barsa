<?php

namespace Lareon\Modules\Academy\Database\Seeders;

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

            /* Admin */
            [
                'title' => 'admin.course.read',
                'description' => 'have access to read one or all courses (in the admin panel)',
            ],
            [
                'title' => 'admin.course.create',
                'description' => 'have access to create a new course (in the admin panel)',
            ],
            [
                'title' => 'admin.course.edit',
                'description' => 'have access to edit courses (in the admin panel)',
            ],
            [
                'title' => 'admin.course.delete',
                'description' => 'have access to delete courses (in the admin panel)',
            ],
            [
                'title'=>'admin.course.trash',
                'description'=>'have access to delete course from database (in the admin panel)',
            ],

            /* Authorization */
            [
                'title' => 'admin.course.access.read',
                'description' => 'have access to read one or all courses (in the admin panel)',
            ],
            [
                'title' => 'admin.course.access.create',
                'description' => 'have access to create a new course (in the admin panel)',
            ],
            [
                'title' => 'admin.course.access.edit',
                'description' => 'have access to edit courses (in the admin panel)',
            ],
            [
                'title' => 'admin.course.access.delete',
                'description' => 'have access to delete courses (in the admin panel)',
            ],
            [
                'title'=>'admin.course.access.trash',
                'description'=>'have access to delete course from database (in the admin panel)',
            ],
            /* Panel */
            [
                'title' => 'panel.course.read',
                'description' => 'have access to read one or all courses (in the user panel)',
            ],
            [
                'title' => 'panel.course.create',
                'description' => 'have access to create a new course (in the user panel)',
            ],
            [
                'title' => 'panel.course.edit',
                'description' => 'have access to edit courses (in the user panel)',
            ],
            [
                'title' => 'panel.course.delete',
                'description' => 'have access to delete courses (in the user panel)',
            ],

            /* client */
            [
                'title' => 'client-episode-download',
                'description' => 'have access to download video files (in the website)',
            ],



        ]);
    }
}
