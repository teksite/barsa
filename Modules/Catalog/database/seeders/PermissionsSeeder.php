<?php

namespace Modules\Catalog\Database\Seeders;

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
            ["title" => "catalog-read", "description" => "Can read catalogs"],
            ["title" => "catalog-create", "description" => "Can create catalogs"],
            ["title" => "catalog-edit", "description" => "Can edit catalogs"],
            ["title" => "catalog-delete", "description" => "Can delete catalogs"],
            ["title" => "catalog-force-delete", "description" => "can delete catalog from database"],
        ]);
    }
}
