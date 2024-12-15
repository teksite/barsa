<?php


use Modules\Academy\Models\Episode;

return [
    'diver' => 'config',
    'mappables' => [
        [
            'file_name' => 'academy_sitemap',
            'single' => [
                'model' => Episode::class,
                'driver' => 'config',

                'image' => [
                    'url_column' => 'featured_image',
                    'description_column' => 'excerpt',
                    'title_column' => 'title',
                ],
                'priority' => 0.7,
                'changeFrequently_column' => 'updated_at',
                'changeFrequently' => 'yearly'

            ],
            'bulk' => [
                'route' => 'courses.index',
                'priority' => 0.6,
                'changeFrequently' => 'weekly'
            ],
        ],
    ]

];
