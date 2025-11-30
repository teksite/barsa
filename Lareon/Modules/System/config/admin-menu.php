<?php
return [
    [
        'title' => 'platform',
        'icon' => 'creativeapp',
        'can' => 'admin.software.read',
        'active' => 'admin.platform.pages.*',
        'children' => [
            [
                'title' => 'list of pages',
                'route' => 'admin.platform.pages.index',
            ],
            [
                'title' => 'create a new page',
                'route' => 'admin.platform.pages.create',
            ],

        ],
    ],
    [
        'title' => 'solutions',
        'icon' => 'light-bulb',
        'can' => 'admin.software.read',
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
