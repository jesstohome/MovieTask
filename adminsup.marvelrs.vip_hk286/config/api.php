<?php
//接口配置文件
return [
    // 默认编码
    'default_charset'                       => 'utf-8',

    // 缓存key列表
    // 公共系统配置信息key
    'cache_common_my_config_key'            =>  'cache_common_my_config_data',

    // 前台顶部导航，后端菜单更新则删除缓存
    'cache_common_home_nav_header_key'      =>  'cache_common_home_nav_header_data',

    // 前台顶部导航
    'cache_common_home_nav_footer_key'      =>  'cache_common_home_nav_footer_data',

    // 商品大分类缓存
    'cache_goods_category_key'              =>  'cache_goods_category_key_data',

    // 应用数据缓存
    'cache_plugins_data_key'                =>  'cache_plugins_data_key_data_',

    // 配置信息一条缓存 拼接唯一标记 [ only_tag ]
    'cache_config_row_key'                  =>  'cache_config_row_data_',

    // 用户缓存信息
    'cache_user_info'                       =>  'cache_user_info_',

    'appurl'                                => 'https://mwdyp.com/',
];
