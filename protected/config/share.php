<?php
/** @var GlobalConfig $globalConfig */

$globalConfig = GlobalConfig::instance();

return [
  'basePath' => $globalConfig->frontendPath,
  'aliases' => [
    'backend' => $globalConfig->backendPath,
    'frontend' => $globalConfig->frontendPath,
    'share' => 'frontend.share',
    'ext' => 'frontend.extensions',
    'nestedset' => 'frontend.extensions.nested-set-behavior',
  ],

  'preload' => [
    'log',
    'eventManager'
  ],

  'import' => [
    'share.*',
    'share.exception.*',
    'share.behaviors.*',
    'share.components.dao.*',
    'share.formatters.*',
    'share.helpers.*',
    'share.validators.*',
    'share.currency.*',
    'share.components.SActiveRecord',
  ],

  'modules' => [
    'elasticSearch' => [
      'class' => argilla\elasticSearch\ElasticSearchModule::class,
    ],
    'news' => [
      'class' => argilla\modules\news\NewsModule::class,
    ],
    'contentSync' => [
      'class' => argilla\modules\contentSync\ContentSyncModule::class,
    ],
    'offerGenerator' => [
      'class' => \argilla\modules\offerGenerator\OfferGeneratorModule::class,
    ],
    'remainder' => [
      'class' => argilla\modules\remainder\RemainderModule::class,
    ],
    'imageImportByDirTree' => [
      'class' => \argilla\modules\imageImportByDirTree\ImageImportByDirTreeModule::class,
    ],
/*    'region' => [
      'class' => \argilla\modules\region\RegionModule::class
    ],*/
    'menuAssignment' => [
      'class' => argilla\modules\menuAssignment\MenuAssignmentModule::class,
    ],
    'rbkMoney' => [
      'class' => \argilla\modules\rbkMoney\RbkMoneyModule::class
    ],
    'qiwi' => [
      'class' => \argilla\modules\qiwi\QiwiModule::class
    ],
    'sberbankPayment' => [
      'class' => \argilla\modules\sberbankPayment\SberbankPaymentModule::class
    ],
    'jsBuilder' => ['class' => \argilla\modules\jsBuilder\JsBuilderModule::class],
    'promoCode' => [
      'class' => \argilla\modules\promoCode\PromoCodeModule::class,
    ],
    'project' => [
      'class' => \argilla\modules\project\ProjectModule::class,
    ],
    'gift' => [
      'class' => \argilla\modules\gift\GiftModule::class
    ],
    'yandexXml' => [
      'class' => \argilla\modules\yandexYml\YandexYmlModule::class
    ],
    'googleXml' => [
      'class' => \argilla\modules\googleXml\GoogleXmlModule::class
    ],
    'abandonedCart' => ['class' => \argilla\modules\abandonedCart\AbandonedCartModule::class],
    'quiz' => ['class' => \argilla\modules\quiz\QuizModule::class],
    'review' => ['class' => \argilla\modules\review\ReviewModule::class],
    'discount' => ['class' => \argilla\modules\discount\DiscountModule::class],
    'productExportImport' => ['class' => \argilla\modules\productExportImport\ProductExportImportModule::class]
  ],

  'components' => [

    'eventManager' => [
      'class' => 'frontend.components.event.EventManager',
    ],

    'db' => [
      'connectionString' => 'mysql:host='.env('DB_HOST', 'argilla').';dbname='.env('DB_NAME', 'argilla'),
      'tablePrefix' => env('DB_PREFIX', 'argilla_'),
      'username' => env('DB_USER', 'prog'),
      'password' => env('DB_PASS', '123'),
      'charset' => 'utf8',
      'schemaCachingDuration' => YII_DEBUG ? null : 3600,
      'enableProfiling' => YII_DEBUG,
      'enableParamLogging' => YII_DEBUG,
    ],

    'dbGeoIp' => [
      'class' => 'system.db.CDbConnection',
      'connectionString' => 'sqlite:'.env('GEOIP_DB_PATH', '/usr/local/share/geoip/sng.sqlite3'),
      'charset' => 'utf8',
    ],

    'esConnection' => [
      'class' => \argilla\elasticSearch\common\components\yiiElasticSearchExtended\Connection::class,
      'baseUrl' => env('ES_DSN', 'http://localhost:9200/'),
    ],

    'cache' => [
      'class' => YII_DEBUG ? 'system.caching.CDummyCache' : 'system.caching.CFileCache',
      'keyPrefix' => crc32(__DIR__.'/.env').filemtime(__DIR__.'/.env'),
    ],

    'cackle' => [
      'class' => 'ext.cackle.Cackle',
      'siteId' => env('CACKLE_SITE_ID'),
      'siteApiKey' => env('CACKLE_SITE_API_KEY'),
    ],

    'format' => [
      'class' => 'frontend.share.formatters.SFormatter',
      'datetimeFormat' => 'd.m.Y H:i:s',
      'dateFormat' => 'd.m.Y',
      'timeFormat' => 'H:i:s',
      'numberFormat' => [
        'decimals' => 0,
        'decimalSeparator' => ',',
        'thousandSeparator' => ' '
      ],
    ],

    'phpThumb' => [
      'class' => 'ext.phpthumb.EPhpThumb',
      'options' => [
        'jpegQuality' => '85',
      ],
    ],

    'notification' => [
      'class' => 'frontend.share.SNotification',
    ],
  ],

  'params' => [
    'salt' => env('APP_SALT'),
  ],
];