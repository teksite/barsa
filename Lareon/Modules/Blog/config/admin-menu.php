<?php
return [
    [
        'title' => 'blog',
        'icon' => 'paper-text',
        'can' => 'admin.blog.post.read',
        'active' => 'admin.blog.*',
        'children' => [
            [
                'title' => 'posts',
                'route' => 'admin.blog.posts.index',
            ], [
                'title' => 'annotations',
                'route' => 'admin.blog.annotations.index',
            ], [
                'title' => 'categories',
                'route' => 'admin.blog.categories.index',
            ], [
                'title' => 'pinned posts',
                'route' => 'admin.blog.pinned.index',
            ]
        ],
    ],


];
