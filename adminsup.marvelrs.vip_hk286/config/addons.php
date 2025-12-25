<?php

return [

    // 自动加载，插件命令行模式下必须
    'autoload'       => true,

    // 默认插件入口路径
    'path'           => 'addons',

    // 默认方法
    'default_action' => 'index',

    'route' => [
        '/qrcode$' => 'qrcode/index/index',
        '/qrcode/build$' => 'qrcode/index/build',
        '/third.html$' => 'third/index/index',
        '/third/connect/[:platform]' => 'third/index/connect',
        '/third/admin_connect/[:platform]' => 'third/index/admin_connect',
        '/third/callback/[:platform]' => 'third/index/callback',
        '/third/bind/[:platform]' => 'third/index/bind',
        '/third/unbind/[:platform]' => 'third/index/unbind',
        0 => [
            'addon' => 'cloudstore',
            'domain' => 'http://XXX',
            'rule' => [
            ],
        ],
    ],
];