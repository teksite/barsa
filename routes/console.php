<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Modules\Announcement\Models\Announcement;
use Modules\Main\Http\Controllers\Services\SitemapServices;
use Modules\Main\Models\OneTimePassword;

Artisan::command('app:clear-batch', function () {
    Artisan::call('queue:prune-batch --unfinished=336');
    Artisan::call('queue:prune-batch --cancelled=168');
    Artisan::call('queue:prune-batch --hours=720');

})->purpose('deleting batches and job , active code of user')->dailyAt('00:00');

Artisan::command('app:clear-announcement', function () {
   Announcement::query()->where('pinned',true)->whereDate('created_at','<=',now()->subMonths(6))->whereNull('read_at')->forceDelete();
   Announcement::query()->where('pinned',true)->whereDate('created_at','<=',now()->subMonths(3))->whereNotNull('read_at')->forceDelete();

   Announcement::query()->where('pinned',false)->whereDate('created_at','<=',now()->subMonths(2))->forceDelete();
   Announcement::query()->where('pinned',false)->whereDate('created_at','<=',now()->subMonths(1))->forceDelete();

})->purpose('deleting expired announcement')->dailyAt('00:01');

Artisan::command('app:generate-sitemap', function () {
    $services= new SitemapServices();
    $services->makeSitemapsDir();
    $services->generateSitemaps();
})->purpose('generating sitemap')->dailyAt('00:02');

Artisan::command('app:clear-otp', function () {
    OneTimePassword::expiredDeleteCodes();
})->purpose('deleting expired OTP')->dailyAt('00:03');

