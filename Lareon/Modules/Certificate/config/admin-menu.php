<?php
return [
    [
        'title' => 'certificates',
        'icon' => 'paper-certificate',
        'can' => 'admin.certificate.read',
        'active' => 'admin.certificates.*',
        'children' => [
            [
                'title' => 'list of certificates',
                'route' => 'admin.certificates.index',
            ], [
                'title' => 'create a new certificate',
                'route' => 'admin.certificates.create',
            ], [
                'title' => 'list of groups',
                'route' => 'admin.certificates.groups.index',
            ]
        ],
    ],


];
