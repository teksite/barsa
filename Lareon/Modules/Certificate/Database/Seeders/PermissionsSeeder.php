<?php

namespace Lareon\Modules\Certificate\Database\Seeders;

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

            /* Certificates */
            [
                'title'=>'admin.certificate.read',
                'description'=>'have access to read one or all certificates (in the admin panel)',
            ],
            [
                'title'=>'admin.certificate.create',
                'description'=>'have access to create a new certificate (in the admin panel)',
            ],
            [
                'title'=>'admin.certificate.edit',
                'description'=>'have access to edit certificates (in the admin panel)',
            ],
            [
                'title'=>'admin.certificate.delete',
                'description'=>'have access to delete certificates (in the admin panel)',
            ],
            [
                'title'=>'admin.certificate.trash',
                'description'=>'have access to delete certificates from database (in the admin panel)',
            ],
        ]);
    }
}
