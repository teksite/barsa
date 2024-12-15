<?php


use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;

return [
    [
        'name' => 'courses',
        'model' => Episode::class,
        'columns' => ['title', 'body'],
        'relations' => ['tags'],
        'permissions' => ['client-panel']
    ],
    [
        'name' => 'episodes',
        'model' => Course::class,
        'columns' => ['title', 'body'],
        'relations' => ['tags'],
        'permissions' => ['client-panel']

    ],


];
