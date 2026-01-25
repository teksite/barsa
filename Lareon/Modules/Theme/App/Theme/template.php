<?php

return [

    'page' => [
        'home' => [

            [
                'template' => 'dynamic.media',
                'key' => 'banner',
                'label' => 'banner',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'introduction',
                'label' => 'introduction',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'features',
                'label' => 'features',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'solutions',
                'label' => 'solutions',
            ],
            [
                'template' => 'static.content',
                'key' => 'about',
                'label' => 'about',
            ],
            [
                'template' => 'sections.select-ajax',
                'key' => 'customers',
                'label' => 'customers',
                'attributes' => [
                    'multiple' => true,
                    'required' => false,
                    'model' => \Lareon\Modules\Customer\App\Models\Customer::class,
                    "dataValue" => 'id',
                    "dataLabel" => 'title',
                    "dataSearch" => 'title',
                    "url" => route('admin.ajax.customers.get')
                ]

            ],
        ],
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
                'template' => 'dynamic.table-content',
                'key' => 'panel',
                'label' => 'panel',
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
                'template' => 'static.content',
                'key' => 'callback',
                'label' => 'callback',
            ],
            [
                'template' => 'static.address',
                'key' => 'address',
                'label' => 'address',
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
        'customer-experiences' => [
            [
                'template' => 'dynamic.media-out-content',
                'key' => 'customers',
                'label' => 'customers',
            ]
        ]
    ],

    'platform' => [
        'plugins' => [
            [
                'template' => 'dynamic.media-script-content',
                'key' => 'plugins',
                'label' => 'plugins',
            ]
        ],
        'ai' => [
            [
                'template' => 'dynamic.content-content',
                'key' => 'advantages',
                'label' => 'advantages',
            ], [
                'template' => 'dynamic.single-content',
                'key' => 'features',
                'label' => 'features',
            ], [
                'template' => 'dynamic.media-content',
                'key' => 'projects',
                'label' => 'projects',
            ],

        ],
        'interface' => [
            [
                'template' => 'dynamic.content-content',
                'key' => 'features',
                'label' => 'features',
            ]
        ],
        'security' => [
            [
                'template' => 'dynamic.single-content',
                'key' => 'features',
                'label' => 'features',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'advantages',
                'label' => 'advantages',
            ],
        ],
        'report-builder' => [
            [
                'template' => 'static.media',
                'key' => 'visualization',
                'label' => 'visualization',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'features',
                'label' => 'features',
            ],
            [
                'template' => 'dynamic.media-content',
                'key' => 'reports',
                'label' => 'reports',
            ],
        ],
        'form-builder' => [
            [
                'template' => 'static.media',
                'key' => 'visualization',
                'label' => 'visualization',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'facilities',
                'label' => 'facilities',
            ], [
                'template' => 'dynamic.content-content',
                'key' => 'parts',
                'label' => 'parts',
            ]
        ],
        'process-builder' => [
            [
                'template' => 'static.media',
                'key' => 'single-media',
                'label' => 'image',
            ],
            [
                'template' => 'dynamic.content-content',
                'key' => 'advantages',
                'label' => 'advantages',
            ], [
                'template' => 'dynamic.media-content',
                'key' => 'parts',
                'label' => 'parts',
            ]
        ],
        'trial' => [
            [
                'template' => 'static.media',
                'key' => 'single-media',
                'label' => 'extra media',
            ],
            [
                'template' => 'dynamic.table-content',
                'key' => 'features',
                'label' => 'features',
            ],
            [
                'template' => 'dynamic.single-content',
                'key' => 'requirements',
                'label' => 'requirements',
            ],
            [
                'template' => 'dynamic.media-content',
                'key' => 'training',
                'label' => 'training',
            ],
        ],
        'overview' => [
            [
                'template' => 'dynamic.content-content',
                'key' => 'details',
                'label' => 'details',
            ], [
                'template' => 'dynamic.content-content',
                'key' => 'quotes',
                'label' => 'quotes',
            ], [
                'template' => 'dynamic.content-content',
                'key' => 'parts',
                'label' => 'parts',
            ], [
                'template' => 'dynamic.content-content',
                'key' => 'structure',
                'label' => 'structure',
            ],
            [
                'namespace' => 'catalog',
                'template' => 'sections.catalogs',
                'key' => 'catalog',
                'label' => 'catalog',
            ],
        ],
    ],

    'post' => [
        'has-form' => [
            [
                'namespace' => 'theme',
                'template' => 'static.blog-form',
                'key' => 'has_form',
                'label' => 'has form?',

            ],

        ],
        'faq' => [
            [
                'template' => 'dynamic.faq',
                'key' => 'faq',
                'label' => 'faq',
                'name' => 'faq',
            ],

        ],
    ]

];
