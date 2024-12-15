<?php

namespace Modules\Certificate\Database\Seeders;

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
            ["title" => "certificate-read", "description" => "Can read certificates"],
            ["title" => "certificate-create", "description" => "Can create certificates"],
            ["title" => "certificate-edit", "description" => "Can edit certificates"],
            ["title" => "certificate-delete", "description" => "Can delete certificates"],
            ["title" => "certificate-group-read", "description" => "Can delete certificates groups"],
            ["title" => "certificate-group-create", "description" => "Can delete certificates groups"],
            ["title" => "certificate-group-edit", "description" => "Can delete certificates groups"],
            ["title" => "certificate-group-delete", "description" => "Can delete certificates groups"],
            ["title" => "certificate-force-delete", "description" => "can delete certificate from database"],
        ]);
    }
}
