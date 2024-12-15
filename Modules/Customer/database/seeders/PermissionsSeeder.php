<?php

namespace Modules\Customer\Database\Seeders;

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
            ["title" => "customer-read", "description" => "Can read customers"],
            ["title" => "customer-create", "description" => "Can create customers"],
            ["title" => "customer-edit", "description" => "Can edit customers"],
            ["title" => "customer-delete", "description" => "Can delete customers"],
            ["title" => "customer-force-delete", "description" => "can delete customer from database"],

        ]);
    }
}
