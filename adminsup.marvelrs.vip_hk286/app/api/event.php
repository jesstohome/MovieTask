<?php
// 事件定义文件
return [
    'bind' => [
    ],

    'listen' => [
        'UserRegisterSuccessed' => [
            'app\api\listener\UserRegisterSuccessed',
        ],
        'UserLoginSuccessed' => [
            'app\api\listener\UserLoginSuccessed',
        ],
        'OrderPayAfter' => [
            'app\api\listener\OrderPayAfter',
        ]
    ],
];
