<?php


return [
    'sitemap' => [
        'single' => [
            [
                'model' => \Modules\Blog\Models\Post::class,
                'image' => 'featured_image',
                'setChangeFrequency' => 'yearly',
                'setPriority' => '0.7',
            ],
        ],
        'bulk' => [
            [
                //  'route' => route('posts.index'),
                'setChangeFrequency' => 'yearly',
                'setPriority' => '0.6',]
        ],
    ]

];
