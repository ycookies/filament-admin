<?php

return [
    'navigation' => [
        'label'        => 'Admin User',
        'plural_label' => 'Admin Users',
        'group'        => 'Administration',
    ],

    'sections' => [
        'basic'    => 'Basic Information',
        'security' => 'Security',
        'meta'     => 'Additional Details',
    ],

    'fields' => [
        'name'                  => 'Name',
        'username'              => 'Username',
        'parent_id'             => 'Parent Admin',
        'password'              => 'Password',
        'password_confirmation' => 'Confirm Password',
        'avatar'                => 'Avatar',
        'order'                 => 'Sort Order',
        'email'                 => 'Email',
        'email_verified_at'     => 'Email Verified At',
        'wx_openid'             => 'WeChat OpenID',
        'is_active'             => 'Status',
        'created_at'            => 'Created At',
        'updated_at'            => 'Updated At',
    ],

    'options' => [
        'status' => [
            '1' => 'Active',
            '0' => 'Inactive',
        ],
        'parent' => [
            'root' => 'No Parent',
        ],
    ],
];

