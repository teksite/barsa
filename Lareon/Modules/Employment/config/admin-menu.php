<?php
return [
    [
        'title' => 'opportunities',
        'icon' => 'briefcase',
        'can' => 'admin.vacancy.*',
        'active' => 'admin.vacancy.*',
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
