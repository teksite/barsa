<?php


use Modules\System\Models\PlatformPage;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

return [
    [
        'name' => 'solutions',
        'model' => Solution::class,
        'columns' => ['title', 'body' ,'introduction'],
        'relations' => ['tags'],

    ],
    [
        'name' => 'software',
        'model' => Software::class,
        'columns' => ['title', 'body' ,'introduction'],
        'relations' => ['tags'],

    ],
    [
        'name' => 'system builder',
        'model' => PlatformPage::class,
        'columns' => ['title', 'body' ,'introduction'],
        'relations' => ['tags','meta'],

    ],
];
