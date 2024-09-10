<?php

use Modules\Customer\Models\Customer;

return [
    'diver' => 'instance',
    'mappables' => [
        [
            'file_name' => 'customer_sitemap',
            'single' => [
                'model' => Customer::class,
                'driver' => 'config',
                'image' => [
                    'url_column' => 'icon',
                    'title_column' => 'title',
                ],
                'priority' => 0.6,
                'changeFrequently_column' => 'updated_at'

            ],
            'bulk' => [
                'route' => 'customers.index',
                'priority' => 0.6,
                'changeFrequently' => 'monthly'
            ],

        ],

    ]

];
