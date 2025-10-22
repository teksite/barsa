<?php

return [
    /*

     content
    radio *********
    dynamic-table
    dynamic-content
    get-models
    faq
     */
    'page' => [
        'about' => [
            [
                'template' => 'static.content',
                'key' => 'team',
                'label' => 'team',
            ],
            [
                'template' => 'static.content',
                'key' => 'goal',
                'label' => 'goal',
            ]
        ],
        'employment' => [
            [
                'template' => 'dynamic.content-content',
                'key' => 'benefits',
                'label' => 'benefits',
            ],

        ],
        'partnership' => [
            [
                'template' => 'static.content',
                'key' => 'explanation',
                'label' => 'explanation',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'companies',
                'label' => 'companies',
            ],
        ],
        'consultation' => [
            [
                'template' => 'static.content',
                'key' => 'explanation',
                'label' => 'explanation',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'benefits',
                'label' => 'benefits',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'advantages',
                'label' => 'advantages',
            ],
        ],
        'event' => [
//            [
//                'template' => 'radio',
//                'key' => 'active',
//                'label' => 'active form',
//                'options' => ['activate' => 'activate', 'deactivate' => 'deactivate'],
//            ],
//            [
//                'template' => 'dynamic-table',
//                'key' => 'table',
//                'label' => 'table',
//            ],
            [
                'template' => 'static.content',
                'key' => 'items',
                'label' => 'items',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'speacher',
                'label' => 'speacher',
            ],
   //         [
//                'template' => 'get-models',
//                'key' => 'posts',
//                'label' => 'posts',
//                'multiple' => true,
//                "dataValue" => 'id',
//                "dataLabel" => 'title',
//                "dataSearch" => 'title',
//                "url" => '/tkadmin/ajax/blog/posts/get',
//                'model' => \Modules\Blog\Models\Post::class
//            ],
        ],
        /*            'university-interact' => [
                        [
                            'template' => 'content',
                            'key' => 'student',
                            'label' => 'student',
                        ],
                        [
                            'template' => 'content',
                            'key' => 'course',
                            'label' => 'course',
                        ],
                        [
                            'template' => 'content',
                            'key' => 'project',
                            'label' => 'project',
                        ],
                        [
                            'template' => 'content',
                            'key' => 'finance',
                            'label' => 'finance',
                        ],
                    ],


                    */
    ],
    /*
     'platform'=>[
         'overview' => [
             [
                 'template' => 'content',
                 'key' => 'bpms',
                 'label' => 'bpms',
             ], [
                 'template' => 'content',
                 'key' => 'lowcode',
                 'label' => 'lowcode',
             ], [
                 'template' => 'dynamic-content',
                 'key' => 'quotes',
                 'label' => 'quotes',
             ], [
                 'template' => 'dynamic-content',
                 'key' => 'parts',
                 'label' => 'parts',
             ], [
                 'template' => 'dynamic-content',
                 'key' => 'structure',
                 'label' => 'structure',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ],
         ],
         'trial' => [
             [
                 'template' => 'content',
                 'key' => 'features',
                 'label' => 'features',
             ], [
                 'template' => 'dynamic-table',
                 'key' => 'table',
                 'label' => 'table',
             ], [
                 'template' => 'dynamic-videos',
                 'key' => 'videos',
                 'label' => 'videos',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ],
         ],
         'process-builder' => [
             [
                 'template' => 'content',
                 'key' => 'bpms',
                 'label' => 'bpms',
             ],  [
                 'template' => 'dynamic-content',
                 'key' => 'advantages',
                 'label' => 'advantages',
             ],[
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
         'form-builder' => [
             [
                 'template' => 'content',
                 'key' => 'dataFields',
                 'label' => 'fields',
             ], [
                 'template' => 'content',
                 'key' => 'buttonEvent',
                 'label' => 'events',
             ], [
                 'template' => 'content',
                 'key' => 'security',
                 'label' => 'security',
             ], [
                 'template' => 'content',
                 'key' => 'ui',
                 'label' => 'ui',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
         'report-builder' => [
             [
                 'template' => 'dynamic-content',
                 'key' => 'features',
                 'label' => 'features',
             ], [
                 'template' => 'gallery',
                 'key' => 'reports',
                 'label' => 'reports',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
         'interface' => [
             [
                 'template' => 'dynamic-content',
                 'key' => 'features',
                 'label' => 'features',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
         'security' => [
             [
                 'template' => 'dynamic-content',
                 'key' => 'advantages',
                 'label' => 'advantages',
             ], [
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
         'plugins' => [
             [
                 'template' => 'dynamic-videos',
                 'key' => 'plugins',
                 'label' => 'plugins',
             ]
         ],

         'ai' => [
             [
                 'template' => 'dynamic-content',
                 'key' => 'advantages',
                 'label' => 'advantages',
             ],[
                 'template' => 'dynamic-list',
                 'key' => 'features',
                 'label' => 'features',
             ], [
                 'template' => 'dynamic-content',
                 'key' => 'projects',
                 'label' => 'projects',
             ],[
                 'template' => 'faq',
                 'key' => 'faq',
                 'label' => 'faq',
             ]
         ],
     ]
     */
];
