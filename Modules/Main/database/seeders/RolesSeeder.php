<?php

namespace Modules\Main\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Main\Models\Permission;
use Modules\Main\Models\Role;

class RolesSeeder extends Seeder
{

    public function run(): void
    {
        Role::query()->insertOrIgnore([
            [
                'title' => 'administrator',
                'description' => 'this role has all permissions and cannot be deleted'
            ], [
                'title' => 'admin',
                'description' => 'this role has all permissions'
            ], [
                'title' => 'user',
                'description' => 'this role can access to panel and its branches'
            ], [
                'title' => 'abandonment',
                'description' => 'this role registered but has no permission'
            ]
        ]);

        $administratorRole = Role::firstWhere('title', 'administrator')->permissions()->attach(Permission::all());
        $adminRole = Role::firstWhere('title', 'admin')->permissions()->attach(Permission::all());
        $userRole = Role::firstWhere('title', 'user')->permissions()->attach(Permission::where('title', 'like', 'client-%')->get());

    }
}
