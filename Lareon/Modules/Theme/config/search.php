<?php

return [
    'models' => [
        [
            'label' => 'tags',
            'model' => \Lareon\Modules\Tag\App\Models\Tag::class,
            'columns' => ['title'],
        ],

        [
            'label' => 'posts',
            'model' => \Lareon\Modules\Blog\App\Models\Post::class,
            'columns' => ['excerpt', 'body', 'title'],

        ],
        [
            'label' => 'platform',
            'model' => \Lareon\Modules\System\App\Models\PlatformPage::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],
        ],

        [
            'label' => 'software',
            'model' => \Lareon\Modules\System\App\Models\Software::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],

        ],
        [
            'label' => 'solutions',
            'model' => \Lareon\Modules\System\App\Models\Solution::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],

        ],
        [
            'label' => 'pages',
            'model' => \Lareon\Modules\Page\App\Models\Page::class,
            'columns' => ['excerpt', 'body', 'title'],

        ],
        [
            'label' => 'courses',
            'model' => \Lareon\Modules\Academy\App\Models\Course::class,
            'columns' => ['excerpt', 'body', 'title'],

        ],
        [
            'label' => 'episodes',
            'model' => \Lareon\Modules\Academy\App\Models\Episode::class,
            'columns' => ['excerpt', 'body', 'title'],

        ],

    ]
];
