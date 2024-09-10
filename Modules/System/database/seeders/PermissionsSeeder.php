<?php

namespace Modules\System\Database\Seeders;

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
            ["title" => "software-read", "description" => "Can read software"],
            ["title" => "software-create", "description" => "Can create software"],
            ["title" => "software-edit", "description" => "Can edit software"],
            ["title" => "software-delete", "description" => "Can delete software"],
            ["title" => "software-force-delete", "description" => "can delete software from database"],

        ]);
    }
}
