<?php
// 事件定义文件
return [
    'bind' => [
    ],

    'listen' => [
        'AppInit'  => [
            \app\backend\listener\ViewInitListener::class,
        ],
        'HttpRun'  => [
            \app\backend\listener\ViewInitListener::class,
        ],
        'HttpEnd'  => [],
        'LogLevel' => [],
        'LogWrite' => [],
    ],

    'subscribe' => [
    ],
];
