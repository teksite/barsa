<?php

namespace Modules\Employment\Database\Seeders;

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
            ["title" => "job-opportunity-read", "description" => "Can read job opportunities"],
            ["title" => "job-opportunity-create", "description" => "Can create job opportunities"],
            ["title" => "job-opportunity-edit", "description" => "Can edit job opportunities"],
            ["title" => "job-opportunity-delete", "description" => "Can delete job opportunities"],
            ["title" => "job-opportunity-force-delete", "description" => "can delete job opportunities from database"],

            ["title" => "job-demand-read", "description" => "Can read job demands"],
            ["title" => "job-demand-create", "description" => "Can create job demands"],
            ["title" => "job-demand-edit", "description" => "Can edit job demands"],
            ["title" => "job-demand-delete", "description" => "Can delete job demands"],
            ["title" => "job-demand-force-delete", "description" => "can delete demands from database"],
        ]);
    }
}
