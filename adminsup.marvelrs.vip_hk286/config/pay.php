<?php
//接口配置文件
return [
    // 默认编码
    'paylist'            => [
//        [
//            'title'=> 'Bank card',
//            'sub_title'=> 'BANK',
//            'icon'=> '../../static/icon/pay/qe-pay1.png',
//            'paytype'=> 'bankcard',
//            'platform'=> 'bank',
//        ],
//        [
//            'title'=> 'QEPay-B2C',
//            'sub_title'=> 'B2C',
//            'icon'=> '../../static/icon/pay/qe-pay1.png',
//            'paytype'=> 'qepay',
//            'platform'=> 220,
//        ],
//        [
//            'title'=> 'QEPay-OVO',
//            'sub_title'=> 'OVO',
//            'icon'=> '../../static/icon/pay/qe-pay1.png',
//            'paytype'=> 'qepay1',
//            'platform'=> 222,
//        ],
//        [
//            'title' => 'QEPay',
//            'sub_title' => 'BOLETO',
//            'icon' => '../../static/icon/pay/qe-pay2.png',
//            'paytype' => 'qepay',
//            'platform' => 623,
//        ],
//        [
//            'title' => 'SEPPay',
//            'sub_title' => 'PIX',
//            'icon' => '../../static/icon/pay/qe-pay2.png',
//            'paytype' => 'bxpay',
//            'platform' => 101,
//        ],
//        [
//            'title' => 'NinePay',
//            'sub_title' => 'PIX',
//            'icon' => '../../static/icon/pay/qe-pay2.png',
//            'paytype' => 'ninepay',
//            'platform' => 18002,
//        ],
//        [
//            'title'=> 'EntPay',
//            'sub_title'=> 'EntPay',
//            'icon'=> '../../static/icon/pay/qe-pay1.png',
//            'paytype'=> 'entpay',
//            'platform'=> 0,
//        ],
        [
            'title'=> 'GlPay',
            'sub_title'=> 'GlPay',
            'icon'=> '../../static/icon/pay/qe-pay1.png',
            'paytype'=> 'glpay',
            'platform'=> 0,
        ],
    ],
    'bxbanks' => [
        [
            'code' => 'BRL001',
            'name' => 'Banco do Brasil',
        ],
        [
            'code' => 'BRL003',
            'name' => 'Banco da Amazonia',
        ],
        [
            'code' => 'BRL004',
            'name' => 'Banco do Nordeste do Brasil',
        ],
        [
            'code' => 'BRL021',
            'name' => 'Banestes SA - Banco do Estado do Espírito Santo',
        ],
        [
            'code' => 'BRL033',
            'name' => 'Banco Santander',
        ],
        [
            'code' => 'BRL037',
            'name' => 'Banco do Estado do Para',
        ],
        [
            'code' => 'BRL041',
            'name' => 'Banco do Estado do Rio Grande do Sul',
        ],
        [
            'code' => 'BRL047',
            'name' => 'Banco do Estado de Sergipe',
        ],
        [
            'code' => 'BRL070',
            'name' => 'Banco BRB de Brasília',
        ],
        [
            'code' => 'BRL077',
            'name' => 'Banco Intermedium S.A.',
        ],
        [
            'code' => 'BRL084',
            'name' => 'Unicred Norte do Paraná',
        ],
        [
            'code' => 'BRL085',
            'name' => 'Cooperativa Central de Crédito Urbano Cecred',
        ],
        [
            'code' => 'BRL087',
            'name' => 'Banco do Estado de Santa Catarina',
        ],
        [
            'code' => 'BRL090',
            'name' => 'Cooperativa Unicred Central SP',
        ],
        [
            'code' => 'BRL104',
            'name' => 'Banco Caixa Economica Federal',
        ],
        [
            'code' => 'BRL121',
            'name' => 'AGIPLAN',
        ],
        [
            'code' => 'BRL133',
            'name' => 'CRESOL Confederacao',
        ],
        [
            'code' => 'BRL136',
            'name' => 'Cooperativa Unicred de Sete Lagoas',
        ],
        [
            'code' => 'BRL212',
            'name' => 'Banco Original S.A.',
        ],
        [
            'code' => 'BRL218',
            'name' => 'Banco Bonsucesso',
        ],
        [
            'code' => 'BRL237',
            'name' => 'Banco Bradesco',
        ],
        [
            'code' => 'BRL254',
            'name' => 'Parana Banco',
        ],
        [
            'code' => 'BRL260',
            'name' => 'Banco Nubank',
        ],
        [
            'code' => 'BRL318',
            'name' => 'Banco BMG',
        ],
        [
            'code' => 'BRL341',
            'name' => 'Banco Itau',
        ],
        [
            'code' => 'BRL389',
            'name' => 'Banco Mercantil do Brasil',
        ],
        [
            'code' => 'BRL399',
            'name' => 'Banco HSBC',
        ],
        [
            'code' => 'BRL422',
            'name' => 'Banco Safra',
        ],
        [
            'code' => 'BRL633',
            'name' => 'Banco Rendimento',
        ],
        [
            'code' => 'BRL653',
            'name' => 'Banco Indusval',
        ],
        [
            'code' => 'BRL655',
            'name' => 'Banco Votorantim',
        ],
        [
            'code' => 'BRL707',
            'name' => 'BANCO DAYCOVAL S.A.',
        ],
        [
            'code' => 'BRL745',
            'name' => 'Banco Citibank',
        ],
        [
            'code' => 'BRL748',
            'name' => 'Banco Cooperativa Sicred',
        ],
        [
            'code' => 'BRL755',
            'name' => 'Bank of America',
        ],
        [
            'code' => 'BRL756',
            'name' => 'Banco Cooperativa do Brasil',
        ],
        [
            'code' => 'PICPAY',
            'name' => 'Picpay',
        ],
        [
            'code' => 'PIXPAY',
            'name' => 'Pixpay'
        ],
    ],
    // 墨西哥银行卡
    'mxgbanks' => [
        [
            'code' => 'STP',
            'name' => ''
        ],
        [
            'code' => 'ABC CAPITAL',
            'name' => ''
        ],
        [
            'code' => 'ACTINVER',
            'name' => ''
        ],
        [
            'code' => 'AFIRME',
            'name' => ''
        ],
        [
            'code' => 'AKALA',
            'name' => ''
        ],
        [
            'code' => 'AMERICAN EXPRESS',
            'name' => ''
        ],
        [
            'code' => 'ARCUS',
            'name' => ''
        ],
        [
            'code' => 'ASEA',
            'name' => ''
        ],
        [
            'code' => 'AUTOFIN',
            'name' => ''
        ],
        [
            'code' => 'AZTECA',
            'name' => ''
        ],
        [
            'code' => 'BAJIO',
            'name' => ''
        ],
        [
            'code' => 'BAMSA',
            'name' => ''
        ],
        [
            'code' => 'BANAMEX',
            'name' => ''
        ],
        [
            'code' => 'BANCO FINTERRA',
            'name' => ''
        ],
        [
            'code' => 'BANCO S3',
            'name' => ''
        ],
        [
            'code' => 'BANCOMEXT',
            'name' => ''
        ],
        [
            'code' => 'BANCOPPEL',
            'name' => ''
        ],
        [
            'code' => 'BANCREA',
            'name' => ''
        ],
        [
            'code' => 'BANJERCITO',
            'name' => ''
        ],
        [
            'code' => 'BANKAOOL',
            'name' => ''
        ],
        [
            'code' => 'BANOBRAS',
            'name' => ''
        ],
        [
            'code' => 'BANORTE',
            'name' => ''
        ],
        [
            'code' => 'BANREGIO',
            'name' => ''
        ],
        [
            'code' => 'BANSEFI',
            'name' => ''
        ],
        [
            'code' => 'BANSI',
            'name' => ''
        ],
        [
            'code' => 'BARCLAYS',
            'name' => ''
        ],
        [
            'code' => 'BBASE',
            'name' => ''
        ],
        [
            'code' => 'BBVA BANCOMER',
            'name' => ''
        ],
        [
            'code' => 'BMONEX',
            'name' => ''
        ],
        [
            'code' => 'CAJA POP MEXICA',
            'name' => ''
        ],
        [
            'code' => 'CAJA TELEFONIST',
            'name' => ''
        ],
        [
            'code' => 'CB INTERCAM',
            'name' => ''
        ],
        [
            'code' => 'CI BOLSA',
            'name' => ''
        ],
        [
            'code' => 'CIBANCO',
            'name' => ''
        ],
        [
            'code' => 'CLS',
            'name' => ''
        ],
        [
            'code' => 'COMPARTAMOS',
            'name' => ''
        ],
        [
            'code' => 'CONSUBANCO',
            'name' => ''
        ],
        [
            'code' => 'CREDIT SUISSE',
            'name' => ''
        ],
        [
            'code' => 'CRISTOBAL COLON',
            'name' => ''
        ],
        [
            'code' => 'DEUTSCHE',
            'name' => ''
        ],
        [
            'code' => 'DONDE',
            'name' => ''
        ],
        [
            'code' => 'ESTRUCTURADORES',
            'name' => ''
        ],
        [
            'code' => 'EVERCORE',
            'name' => ''
        ],
        [
            'code' => 'FINAMEX',
            'name' => ''
        ],
        [
            'code' => 'FINCOMUN',
            'name' => ''
        ],
        [
            'code' => 'FOMPED',
            'name' => ''
        ],
        [
            'code' => 'FONDO(FIRA)',
            'name' => ''
        ],
        [
            'code' => 'GBM',
            'name' => ''
        ],
        [
            'code' => 'HDI SEGUROS',
            'name' => ''
        ],[
            'code' => 'HIPOTECARIA FEDERAL',
            'name' => ''
        ],
        [
            'code' => 'HSBC',
            'name' => ''
        ],
        [
            'code' => 'ICBC',
            'name' => ''
        ],
        [
            'code' => 'INBURSA',
            'name' => ''
        ],
        [
            'code' => 'INDEVAL',
            'name' => ''
        ],
        [
            'code' => 'INMOBILIARIO',
            'name' => ''
        ],
        [
            'code' => 'INTERCAM BANCO',
            'name' => ''
        ],
        [
            'code' => 'INVERCAP',
            'name' => ''
        ],
        [
            'code' => 'INVESTA BANK',
            'name' => ''
        ],
        [
            'code' => 'INVEX',
            'name' => ''
        ],
        [
            'code' => 'JP MORGAN',
            'name' => ''
        ],
        [
            'code' => 'KUSPIT',
            'name' => ''
        ],
        [
            'code' => 'LIBERTAD',
            'name' => ''
        ],
        [
            'code' => 'MASARI',
            'name' => ''
        ],
        [
            'code' => 'MIFEL',
            'name' => ''
        ],
        [
            'code' => 'MIZUHO BANK',
            'name' => ''
        ],
        [
            'code' => 'INVESTA BANK',
            'name' => ''
        ],
        [
            'code' => 'MONEXCB',
            'name' => ''
        ],
        [
            'code' => 'MULTIVA BANCO',
            'name' => ''
        ],
        [
            'code' => 'NAFIN',
            'name' => ''
        ],
        [
            'code' => 'PAGATODO',
            'name' => ''
        ],
        [
            'code' => 'PROFUTURO',
            'name' => ''
        ],
        [
            'code' => 'REFORMA',
            'name' => ''
        ],
        [
            'code' => 'SABADELL',
            'name' => ''
        ],
        [
            'code' => 'SANTANDER',
            'name' => ''
        ],
        [
            'code' => 'SCOTIABANK',
            'name' => ''
        ],
        [
            'code' => 'TOKYO',
            'name' => ''
        ],
        [
            'code' => 'TRANSFER',
            'name' => ''
        ],
        [
            'code' => 'UNAGRA',
            'name' => ''
        ],
        [
            'code' => 'VALMEX',
            'name' => ''
        ],
        [
            'code' => 'VALUE',
            'name' => ''
        ],
        [
            'code' => 'VE POR MAS',
            'name' => ''
        ],
        [
            'code' => 'VECTOR',
            'name' => ''
        ],
        [
            'code' => 'VOLKSWAGEN',
            'name' => ''
        ],
        [
            'code' => 'WAL-MART',
            'name' => ''
        ],
    ]
];
