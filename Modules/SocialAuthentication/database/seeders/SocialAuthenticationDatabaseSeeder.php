<?php

namespace Modules\SocialAuthentication\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Main\Models\Setting;

class SocialAuthenticationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::query()->create([
            'key' => 'google_authentication',
            'value' => [
                "client_id" => "1023761492319-64ua3g857dve8jh5j635n9gdbec2rb0e.apps.googleusercontent.com",
                "client_secret_key" => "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"
            ],
            'stance' => 'on'
        ])->create([
            'key' => 'linkedin_authentication',
            'value' => [],
            'stance' => 'off'
        ])->create([
            'key' => 'twitter_authentication',
            'value' => [],
            'stance' => 'off'
        ])->create([
            'key' => 'facebook_authentication',
            'value' => [],
            'stance' => 'off'
        ])->create([
            'key' => 'github_authentication',
            'value' => [],
            'stance' => 'off'
        ])->create([
            'key' => 'gitlab_authentication',
            'value' => [],
            'stance' => 'off'
        ]);
    }
}
