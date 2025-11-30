<?php
return [
    [
        'title' => 'job opportunities',
        'icon' => 'briefcase',
        'can' => 'admin.vacancy.read',
        'active' => 'admin.employments.*',
        'children' => [
            [
                'title' => 'list of vacancies',
                'route' => 'admin.employments.vacancies.index',
            ], [
                'title' => 'list of applications',
                'route' => 'admin.employments.applications.index',
            ]
        ],
    ],


];
