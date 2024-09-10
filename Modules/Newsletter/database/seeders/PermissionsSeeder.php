<?php

namespace Modules\Newsletter\Database\Seeders;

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
            ["title" => "newsletter-read", "description" => "Can read newsletters mail"],
            ["title" => "newsletter-create", "description" => "Can create newsletters mail"],
            ["title" => "newsletter-edit", "description" => "Can edit newsletters mail"],
            ["title" => "newsletter-delete", "description" => "Can delete newsletters mail"],
            ["title" => "newsletter-send", "description" => "Can send newsletters"],
        ]);
    }
}
