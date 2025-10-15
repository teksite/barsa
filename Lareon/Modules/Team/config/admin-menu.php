<?php
return [
    [
        'title' => 'teams',
        'icon' => 'users',
        'active' => 'admin.teams.*',

        'children' => [
            [
                'title' => 'List of teams',
                'route' => 'admin.teams.index',
            ], [
                'title' => 'create a new team',
                'route' => 'admin.teams.create',
            ],
        ],
    ],


];
