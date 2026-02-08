<?php

return [
    'models' => [
//        [
//            'label' => 'tags',
//            'model' => \Lareon\Modules\Tag\App\Models\Tag::class,
//            'columns' => ['title'],
//            'selected'=>['title' ,'id']
//        ],

        [
            'label' => 'posts',
            'model' => \Lareon\Modules\Blog\App\Models\Post::class,
            'columns' => ['excerpt', 'body', 'title'],
            'selected'=>['title','slug','featured_image','id']

        ],
        [
            'label' => 'platform',
            'model' => \Lareon\Modules\System\App\Models\PlatformPage::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],
            'selected'=>['title','slug','featured_image','id']
        ],

        [
            'label' => 'software',
            'model' => \Lareon\Modules\System\App\Models\Software::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],
            'selected'=>['title','slug','featured_image','id' ,'solution_id']


        ],
        [
            'label' => 'solutions',
            'model' => \Lareon\Modules\System\App\Models\Solution::class,
            'columns' => ['excerpt', 'body', 'title','introduction'],
            'selected'=>['title','slug','featured_image','id']

        ],
        [
            'label' => 'pages',
            'model' => \Lareon\Modules\Page\App\Models\Page::class,
            'columns' => ['excerpt', 'body', 'title'],
            'selected'=>['title','slug','featured_image','id']

        ],
        [
            'label' => 'courses',
            'model' => \Lareon\Modules\Academy\App\Models\Course::class,
            'columns' => ['excerpt', 'body', 'title'],
            'selected'=>['title','slug','featured_image','id']

        ],
        [
            'label' => 'episodes',
            'model' => \Lareon\Modules\Academy\App\Models\Episode::class,
            'columns' => ['excerpt', 'body', 'title'],
            'selected'=>['title','slug','featured_image','id' ,'course_id'],

        ],

    ]
];
