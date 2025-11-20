<?php

return [
    'navigation' => [
        'label'        => '管理员',
        'plural_label' => '管理员',
        'group'        => '后台管理',
    ],

    'sections' => [
        'basic'    => '基础信息',
        'security' => '安全设置',
        'meta'     => '其他信息',
    ],

    'fields' => [
        'name'                  => '姓名',
        'username'              => '用户名',
        'parent_id'             => '上级管理员',
        'password'              => '密码',
        'password_confirmation' => '确认密码',
        'avatar'                => '头像',
        'order'                 => '排序',
        'email'                 => '邮箱',
        'email_verified_at'     => '邮箱验证时间',
        'wx_openid'             => '微信 OpenID',
        'is_active'             => '启用状态',
        'created_at'            => '创建时间',
        'updated_at'            => '更新时间',
    ],

    'options' => [
        'status' => [
            '1' => '启用',
            '0' => '禁用',
        ],
        'parent' => [
            'root' => '无上级',
        ],
    ],
];

