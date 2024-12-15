<?php

namespace Modules\Academy\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Main\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::query()->insert([
            ["title" => "course-read", "description" => "Can read courses and episodes"],
            ["title" => "course-create", "description" => "Can create courses and episodes"],
            ["title" => "course-edit", "description" => "Can edit courses and episodes"],
            ["title" => "course-delete", "description" => "Can delete courses and episodes"],
            ["title" => "course-force-delete", "description" => "can delete courses and episodes from database"],

            ["title" => "client-episode-download", "description" => "can download video file of episode in the academy"],

            ["title" => "client-course-read", "description" => "an see all courses that owned"],

            ["title" => "course-user-edit", "description" => "can edit courses that owned by users and roles"],
        ]);
    }
}
