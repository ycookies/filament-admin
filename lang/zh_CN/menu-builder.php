<?php

// translations for Biostate/FilamentMenuBuilder
return [
    'menus'                                       => '菜单管理',
    'menu'                                        => '菜单',
    'menu_name'                                   => '菜单名称',
    'menu_items'                                  => '菜单项',
    'menu_item'                                   => '菜单项',
    'navigation_group'                            => '菜单',
    'configure_menu'                              => '配置菜单',
    'menu_item_information'                       => '如果你调整了菜单项顺序，不会自动保存，请点击保存按钮保存修改。',
    'destroy_menu_item_heading'                   => '删除菜单项',
    'destroy_menu_item_description'               => '确定要删除该菜单项吗？其下的所有子项也会被删除。',
    'menu_saved'                                  => '菜单已保存',
    'empty_menu_items_hint_1'                     => '当前菜单中还没有任何菜单项。',
    'empty_menu_items_hint_2'                     => '可以在左侧面板中添加新的菜单项。',
    'route_helper_text'                           => '请选择一个路由以查看其参数，仅支持已命名的路由。',
    'route_parameters_empty_helper_text'          => '请选择一个路由以查看其参数。',
    'route_parameters_not_found_helper_text'      => '未找到对应的路由参数。',
    'route_parameters_no_parameters_helper_text'  => '该路由无需参数，但你仍然可以使用查询参数。',
    'route_parameters_has_parameters_helper_text' => '路由参数：:parameters，同时也可以使用查询参数。',
    'parameters_helper_text'                      => '可使用的参数：:parameters ',

    'delete_menu_item_tooltip'    => '删除',
    'edit_menu_item_tooltip'      => '编辑',
    'create_sub_item_tooltip'     => '创建子项',
    'view_menu_item_tooltip'      => '查看',
    'go_to_link_tooltip'          => '访问链接',
    'duplicate_menu_item_tooltip' => '复制',

    'form_labels' => [
        'name'              => '名称',
        'slug'              => '别名',
        'target'            => '打开方式',
        'link_class'        => '链接样式类',
        'wrapper_class'     => '包装样式类',
        'url'               => '链接地址',
        'type'              => '类型',
        'route'             => '路由',
        'route_parameters'  => '路由参数',
        'menuable_type'     => '可关联类型',
        'menuable_id'       => '可关联 ID',
        'use_menuable_name' => '使用关联名称',
        'parameters'        => '参数',
    ],
    'form_placeholders' => [
        'name' => '请输入名称',
        'slug' => '请输入别名',
    ],

    'create_menu_item' => '新增菜单项',

    'target' => [
        '_self'  => '当前标签页',
        '_blank' => '新标签页',
    ],

    'component_copy_message' => 'Blade 组件已复制！直接粘贴到你的 Blade 文件即可。',
    'regerate_slug'          => '重新生成别名',
];
