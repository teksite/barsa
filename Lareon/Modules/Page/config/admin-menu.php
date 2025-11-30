<?php
return [
    [
        'title' => 'pages',
        'icon' => 'paper-blank',
        'can' => 'admin.page.read',
        'active' => 'admin.pages.*',

        'children' => [
            [
                'title' => 'list of pages',
                'route' => 'admin.pages.index',
            ], [
                'title' => 'create a new page',
                'route' => 'admin.pages.create',
            ],
        ],
    ],


];
