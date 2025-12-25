<?php
// +----------------------------------------------------------------------
// | 多语言设置
// +----------------------------------------------------------------------

use think\facade\Env;

return [
    // 默认语言
    'default_lang'    => Env::get('lang.default_lang', 'zh-cn'),
    // 允许的语言列表
    'allow_lang_list' => ['zh-cn', 'en-us', 'pt-br', 'ru-ru', 'kka-kka', 'es-es','id-id','tr-tr','tl-tl','vn-vn'],
    // 多语言自动侦测变量名
    'detect_var'      => 'lang',
    // 是否使用Cookie记录
    'use_cookie'      => true,
    // 多语言cookie变量
    'cookie_var'      => 'think_lang',
    // 扩展语言包
    'extend_list'     => [
        'zh-cn'    => [
            app()->getBasePath() . 'lang/zh-cn/common.php',
            app()->getBasePath() . 'lang/zh-cn/user.php',
        ],
        'en-us'    => [
            app()->getBasePath() . 'lang/en-us/common.php',
            app()->getBasePath() . 'lang/en-us/user.php',
        ],
        'pt-br'    => [
            app()->getBasePath() . 'lang/pt-br/common.php',
            app()->getBasePath() . 'lang/pt-br/user.php',
        ],
        'ru-ru'    => [
            app()->getBasePath() . 'lang/ru-ru/common.php',
            app()->getBasePath() . 'lang/ru-ru/user.php',
        ],
        'kka-kka'    => [
            app()->getBasePath() . 'lang/kka-kka/common.php',
            app()->getBasePath() . 'lang/kka-kka/user.php',
        ],
        'tl-tl'    => [
            app()->getBasePath() . 'lang/tl-tl/common.php',
            app()->getBasePath() . 'lang/tl-tl/user.php',
        ],
        'id-id'    => [
            app()->getBasePath() . 'lang/id-id/common.php',
            app()->getBasePath() . 'lang/id-id/user.php',
        ],
        'es-es'   => [
            app()->getBasePath() . 'lang/es-es.php',
        ],
        'tr-tr'   => [
            app()->getBasePath() . 'lang/tr-tr.php',
        ],
        'vn-vn'   => [
            app()->getBasePath() . 'lang/vn-vn.php',
        ]
    ],
    // Accept-Language转义为对应语言包名称
    'accept_language' => [
        'zh' => 'zh-cn', // 中文
        'en' => 'en-us', // 英文
        'es' => 'es-es', //
        'ar' => 'ar-ar',
        'de' => 'de-de',
        'fr' => 'fr-fr',
        'ja' => 'ja-ja',
        'kka' => 'kka-kka', // 哈萨克
        'pt' => 'pt-br',
        'ru' => 'ru-ru', // 俄语
        'tl' => 'tl-tl', // 菲律宾语
        'id' => 'id-id', // 印尼语
        'tr' => 'tr-tr', // 土耳其
        'vn' => 'vn-vn', // 越南
    ],
    'language_list' => [
        'zh' => '中文', // 中文
        'en' => '英文', // 英文
        'es' => '西班牙文', //
        // 'ar' => '阿拉伯语',
        // 'de' => '德语',
        // 'fr' => '法语',
        // 'ja' => '日语',
        // 'kka' => '哈萨克语', // 哈萨克
//         'pt' => '葡萄牙语',
        'ru' => '俄语', // 俄语
        // 'tl' => '菲律宾语', // 菲律宾语
        'id' => '印尼语', // 印尼语
        'tr' => '土耳其语', // 土耳其
        'vn' => '越南语'
    ],
    // 是否支持语言分组
    'allow_group'     => false,
];
