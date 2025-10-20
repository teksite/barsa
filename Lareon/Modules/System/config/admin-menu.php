<?php
return [
    [
        'title' => 'solutions',
        'icon' => 'light-bulb',
        'can' => 'admin.software.*',
        'active' => 'admin.system.solutions.*',
        'children' => [
            [
                'title' => 'list of solutions',
                'route' => 'admin.system.solutions.index',
            ],
            [
                'title' => 'create a new page',
                'route' => 'admin.system.solutions.create',
            ],

        ],
    ],


];
