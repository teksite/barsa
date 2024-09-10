<?php

return [
    'admin_prefix' => 'tkadmin',

    'panel_prefix' => 'panel',

    'auth_prefix' => 'auth',

    'god_mode' => env('GOD_MODE' ,false), //bool

    'start_date' => '2020-02-02 00:00', //Carbon date format

    'sitemap' => 'index', //index, single, auto

    'otp_expired_time' => 15 //minutes

];
/*
    "queue_worker"=>[
        'default',
        'newsletter'=>[
            'max-jobs'=>'1000',
            ' --queue=newsletter --sleep=30,'
        ],
        'notification'

    ],

<?php

   return [
    'diver' => 'instance',
    'mappables' => [
        [
            'file_name' => 'blog_sitemap',
            'single' => [
                'model' => Post::class,
                'driver' => 'instance',
//          'video'=>[
//              'url_column'=>'video',
//              'description_column'=>'description',
//              'title_column'=>'title',
//              'cover_column'=>'cover',
//          ],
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
                'priority' => 0.8,
                'changeFrequently' => 'weekly'
            ],

        ],


];

 */
