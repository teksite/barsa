<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function () {
   Artisan::call('cache:flush-all');
   Artisan::call('comment:clear');
   Artisan::call('auth:clear-resets');
})->daily();

