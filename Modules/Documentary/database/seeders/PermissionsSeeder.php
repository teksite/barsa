<?php

namespace Modules\Documentary\Database\Seeders;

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
            ["title" => "document-read", "description" => "Can read documents"],
            ["title" => "document-create", "description" => "Can create documents"],
            ["title" => "document-edit", "description" => "Can edit documents"],
            ["title" => "document-delete", "description" => "Can delete documents"],
            ["title" => "document-force-delete", "description" => "can delete document from database"]
        ]);
    }
}
