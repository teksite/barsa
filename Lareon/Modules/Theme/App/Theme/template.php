<?php

return [
    /*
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
            [
                'template' => 'static.radio',
                'key' => 'is_active',
                'label' => __('is active?'),
                'variants' => [
                    [
                        'label' => __('no'),
                        'value' => 0,
                    ],
                    [
                        'label' => __('yes'),
                        'value' => 1,
                    ],
                ],
            ],
            [
                'template' => 'dynamic.table-content',
                'key' => 'table',
                'label' => 'table',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'items',
                'label' => 'items',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'speakers',
                'label' => 'speakers',
            ],
            [
                'template' => 'sections.select-ajax',
                'key' => 'posts',
                'label' => 'posts',
                'attributes' => [
                    'multiple' => true,
                    'required' => false,
                    'model' => \Lareon\Modules\Blog\App\Models\Post::class,
                    "dataValue" => 'id',
                    "dataLabel" => 'title',
                    "dataSearch" => 'title',
                    "url" => route('admin.ajax.blog.posts.get')
                ]

            ],
        ],
        'university-interact' => [
            [
                'template' => 'dynamic.single-content',
                'key' => 'cooperation-ways',
                'label' => 'cooperation ways',
            ],
            [
                'template' => 'static.content',
                'key' => 'student',
                'label' => 'student',
            ],
            [
                'template' => 'static.content',
                'key' => 'course',
                'label' => 'course',
            ],
            [
                'template' => 'static.content',
                'key' => 'project',
                'label' => 'project',
            ],
            [
                'template' => 'static.content',
                'key' => 'finance',
                'label' => 'finance',
            ],
        ],
    ],

     'platform'=>[
//         'overview' => [
//             [
//                 'template' => 'content',
//                 'key' => 'bpms',
//                 'label' => 'bpms',
//             ], [
//                 'template' => 'content',
//                 'key' => 'lowcode',
//                 'label' => 'lowcode',
//             ], [
//                 'template' => 'dynamic-content',
//                 'key' => 'quotes',
//                 'label' => 'quotes',
//             ], [
//                 'template' => 'dynamic-content',
//                 'key' => 'parts',
//                 'label' => 'parts',
//             ], [
//                 'template' => 'dynamic-content',
//                 'key' => 'structure',
//                 'label' => 'structure',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ],
//         ],
//         'trial' => [
//             [
//                 'template' => 'content',
//                 'key' => 'features',
//                 'label' => 'features',
//             ], [
//                 'template' => 'dynamic-table',
//                 'key' => 'table',
//                 'label' => 'table',
//             ], [
//                 'template' => 'dynamic-videos',
//                 'key' => 'videos',
//                 'label' => 'videos',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ],
//         ],
//         'process-builder' => [
//             [
//                 'template' => 'content',
//                 'key' => 'bpms',
//                 'label' => 'bpms',
//             ],  [
//                 'template' => 'dynamic-content',
//                 'key' => 'advantages',
//                 'label' => 'advantages',
//             ],[
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ]
//         ],
//         'form-builder' => [
//             [
//                 'template' => 'content',
//                 'key' => 'dataFields',
//                 'label' => 'fields',
//             ], [
//                 'template' => 'content',
//                 'key' => 'buttonEvent',
//                 'label' => 'events',
//             ], [
//                 'template' => 'content',
//                 'key' => 'security',
//                 'label' => 'security',
//             ], [
//                 'template' => 'content',
//                 'key' => 'ui',
//                 'label' => 'ui',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ]
//         ],
//         'report-builder' => [
//             [
//                 'template' => 'dynamic-content',
//                 'key' => 'features',
//                 'label' => 'features',
//             ], [
//                 'template' => 'gallery',
//                 'key' => 'reports',
//                 'label' => 'reports',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ]
//         ],
//         'interface' => [
//             [
//                 'template' => 'dynamic-content',
//                 'key' => 'features',
//                 'label' => 'features',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ]
//         ],
//         'security' => [
//             [
//                 'template' => 'dynamic-content',
//                 'key' => 'advantages',
//                 'label' => 'advantages',
//             ], [
//                 'template' => 'faq',
//                 'key' => 'faq',
//                 'label' => 'faq',
//             ]
//         ],
         'plugins' => [
             [
                 'template' => 'dynamic.media-content',
                 'key' => 'plugins',
                 'label' => 'plugins',
             ]
         ],

         'ai' => [
             [
                 'template' => 'dynamic.content-content',
                 'key' => 'advantages',
                 'label' => 'advantages',
             ],[
                 'template' => 'dynamic.single-content',
                 'key' => 'features',
                 'label' => 'features',
             ], [
                 'template' => 'dynamic.media-content',
                 'key' => 'projects',
                 'label' => 'projects',
             ]
         ],
     ]

];
