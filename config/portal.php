<?php

return [
    'roles' => ['admin', 'editor'],

    'accounts' => [
        'admin' => [
            'name' => 'Administrator STBN',
            'email' => 'admin@stbn.test',
            'password' => env('ADMIN_PASSWORD'),
        ],
        'editor' => [
            'name' => 'Editor STBN',
            'email' => 'editor@stbn.test',
            'password' => env('EDITOR_PASSWORD'),
        ],
    ],
];
