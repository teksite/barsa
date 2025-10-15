<?php
return [
    [
        'title' => 'services',
        'icon' => 'service',
        'active' => 'admin.services.*',

        'children' => [
            [
                'title' => 'List of services',
                'route' => 'admin.services.index',
            ], [
                'title' => 'create a new service',
                'route' => 'admin.services.create',
            ],
        ],
    ],


];
