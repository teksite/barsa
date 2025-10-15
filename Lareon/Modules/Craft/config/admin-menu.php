<?php
return [
    [
        'title' => 'portfolios',
        'icon' => 'sample',
        'can' => 'admin.portfolios.*',
        'active' => 'admin.craft.*',
        'children' => [
            [
                'title' => 'groups',
                'route' => 'admin.craft.groups.index',
            ],/* [
                'title' => 'annotations',
                'route' => 'admin.craft.groups.index',
            ]*/
        ],
    ],


];
