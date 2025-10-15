<?php
return [
    [
        'title' => 'testimonials',
        'icon' => 'quote-end',
        'active' => 'admin.testimonials.*',

        'children' => [
            [
                'title' => 'List of testimonials',
                'route' => 'admin.testimonials.index',
            ], [
                'title' => 'create a new testimonial',
                'route' => 'admin.testimonials.create',
            ],
        ],
    ],


];
