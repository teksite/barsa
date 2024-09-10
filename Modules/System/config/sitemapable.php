<?php


use Modules\System\Models\PlatformPage;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

return [
    'diver' => 'instance',
    'mappables' => [
        [
            'file_name' => 'solutions_sitemap',
            'single' => [
                'model' => Solution::class,
                'driver' => 'instance',
                'image' => [
                    'url_column' => 'featured_image',
                    'description_column' => 'excerpt',
                    'title_column' => 'title',
                ],
                'priority' => 0.8,
                'changeFrequently_column' => 'updated_at'

            ],
            'bulk' => [
                'route' => 'posts.index',
                //'url'=>'/blog'
                'priority' => 0.6,
                'changeFrequently' => 'weekly'
            ],
        ],
        [
            'file_name' => 'solutions_sitemap',
            'single' => [
                'model' => Software::class,
                'driver' => 'instance',
                'image' => [
                    'url_column' => 'featured_image',
                    'description_column' => 'excerpt',
                    'title_column' => 'title',
                ],
                'priority' => 0.8,
                'changeFrequently_column' => 'updated_at'

            ],
        ],
        [
            'file_name' => 'platform_sitemap',
            'single' => [
                'model' => PlatformPage::class,
                'driver' => 'instance',
                'image' => [
                    'url_column' => 'featured_image',
                    'description_column' => 'excerpt',
                    'title_column' => 'title',
                ],
                'priority' => 0.8,
                'changeFrequently_column' => 'updated_at'

            ],
        ],

    ]

];
