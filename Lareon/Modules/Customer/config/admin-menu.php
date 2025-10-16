<?php
return [
    [
        'title' => 'customer',
        'icon' => 'customer',
        'can' => 'admin.customers.*',
        'active' => 'admin.customers.*',
        'children' => [
            [
                'title' => 'customers',
                'route' => 'admin.blog.posts.index',
            ], [
                'title' => 'annotations',
                'route' => 'admin.blog.annotations.index',
            ], [
                'title' => 'categories',
                'route' => 'admin.blog.categories.index',
            ]
        ],
    ],


];
