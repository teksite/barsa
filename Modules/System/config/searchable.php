<?php


use Modules\System\Models\PlatformPage;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

return [
    [
        'name' => 'solutions',
        'model' => Solution::class,
        'columns' => ['title', 'body' ,'introduction'],
    ],
    [
        'name' => 'software',
        'model' => Software::class,
        'columns' => ['title', 'body' ,'introduction'],
    ],
    [
        'name' => 'system builder',
        'model' => PlatformPage::class,
        'columns' => ['title', 'body' ,'introduction'],
    ],
];
