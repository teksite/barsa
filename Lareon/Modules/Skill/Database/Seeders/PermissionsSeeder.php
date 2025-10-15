<?php

namespace Lareon\Modules\Skill\Database\Seeders;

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
            /* Posts */
            [
                'title' => 'admin.skill.read',
                'description' => 'have access to read one or all skills (in the admin panel)',
            ],
            [
                'title' => 'admin.skill.create',
                'description' => 'have access to create a new skill (in the admin panel)',
            ],
            [
                'title' => 'admin.skill.edit',
                'description' => 'have access to edit skills (in the admin panel)',
            ],
            [
                'title' => 'admin.skill.delete',
                'description' => 'have access to delete skills (in the admin panel)',
            ],
            [
                'title' => 'admin.skill.trash',
                'description' => 'have access to delete skills from database (in the admin panel)',
            ],
        ]);
    }
}
