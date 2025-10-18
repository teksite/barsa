<?php

namespace Lareon\Modules\Customer\Database\Seeders;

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


            /* customers */
            [
                'title'=>'admin.customer.read',
                'description'=>'have access to read one or all customers (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.create',
                'description'=>'have access to create a new customer (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.edit',
                'description'=>'have access to edit customers (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.delete',
                'description'=>'have access to delete customers (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.trash',
                'description'=>'have access to delete customers from database (in the admin panel)',
            ],

            /*Attributes*/
            [
                'title'=>'admin.customer.attribute.read',
                'description'=>'have access to read one or all customer attributes (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.attribute.create',
                'description'=>'have access to create a new customer attribute (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.attribute.edit',
                'description'=>'have access to edit customer attributes (in the admin panel)',
            ],
            [
                'title'=>'admin.customer.attribute.delete',
                'description'=>'have access to delete customer attributes (in the admin panel)',
            ],

        ]);
    }
}
