<?php
return [
    [
        'title' => 'academy',
        'icon' => 'education',
        'can' => 'admin.course.read',
        'active' => 'admin.academy.*',
        'children' => [
            [
                'title' => 'list of courses',
                'route' => 'admin.academy.courses.index',
            ],
            [
                'title' => 'list of episodes',
                'route' => 'admin.academy.episodes.index',
            ],
            [
                'title' => 'list of groups',
                'route' => 'admin.academy.groups.index',
            ],
            [
                'title' => 'authorization',
                'route' => 'admin.academy.users.index',
            ]
        ],
    ],


];
