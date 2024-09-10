<?php

namespace Modules\Captcha\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Main\Models\Setting;

class CaptchaDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::query()->create([
            'key' => 'captcha_local',
            'value' => [],
            'stance' => 'on',
        ])->create([
            'key' => 'captcha_google_v2',
            'value' => ['site_key' => '6LfQeIopAAAAABgq8xd2tgbUAs31NM9Aomy4k_Kz', 'secret_key' => '6LfQeIopAAAAAI7R4BgpdzaCUE3W9-m_KgY2qLfC'],
            'stance' => 'off',
        ]);
    }
}
