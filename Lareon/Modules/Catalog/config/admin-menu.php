<?php
return [
    [
        'title' => 'catalog',
        'icon' => 'book-opened',
        'can' => 'admin.catalog.read',
        'active' => 'admin.catalogs.*',
        'children' => [
            [
                'title' => 'list of catalogs',
                'route' => 'admin.catalogs.index',
            ], [
                'title' => 'create a new catalog',
                'route' => 'admin.catalogs.create',
            ],
        ],
    ],


];
