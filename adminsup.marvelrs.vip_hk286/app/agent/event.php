<?php
// 事件定义文件
return [
    'bind' => [
    ],

    'listen' => [
        'AppInit'  => [
            \app\agent\listener\ViewInitListener::class,
        ],
        'HttpRun'  => [
            \app\agent\listener\ViewInitListener::class,
        ],
        'HttpEnd'  => [],
        'LogLevel' => [],
        'LogWrite' => [],
    ],

    'subscribe' => [
    ],
];
