<?php
use Modules\Documentary\Models\Document;


return [
    'diver' => 'instance',
    'mappables' => [
        [
            'file_name' => 'documents_sitemap',
            'single' => [
                'model' => Document::class,
                'driver' => 'instance',
                'image' => [
                    'url_column' => 'featured_image',
                    'description_column' => 'excerpt',
                    'title_column' => 'title',
                ],
                'priority' => 0.7,
                'changeFrequently_column' => 'updated_at',
                'changeFrequently' => 'monthly'


            ],
            'bulk' => [
                'route' => 'documents.index',
                //'url'=>'/blog'
                'priority' => 0.6,
                'changeFrequently' => 'weekly'
            ],

        ],

    ]

];
