<?php
return [
    [
        'title' => 'customer',
        'icon' => 'customer',
        'can' => 'admin.customer.read',
        'active' => 'admin.customers.*',
        'children' => [
            [
                'title' => 'list of customers',
                'route' => 'admin.customers.index',
            ], [
                'title' => 'create a new customer',
                'route' => 'admin.customers.create',
            ], [
                'title' => 'list of attributes',
                'route' => 'admin.customers.attributes.index',
            ]
        ],
    ],


];
