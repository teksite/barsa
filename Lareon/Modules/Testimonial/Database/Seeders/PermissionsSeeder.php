<?php

namespace Lareon\Modules\Testimonial\Database\Seeders;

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

            [
                'title'=>'admin.testimonial.read',
                'description'=>'have access to read one or all testimonials (in the admin panel)',
            ],
            [
                'title'=>'admin.testimonial.create',
                'description'=>'have access to create a new blog testimonial (in the admin panel)',
            ],
            [
                'title'=>'admin.testimonial.edit',
                'description'=>'have access to edit testimonials (in the admin panel)',
            ],
            [
                'title'=>'admin.testimonial.delete',
                'description'=>'have access to delete testimonials (in the admin panel)',
            ],
        ]);
    }
}
