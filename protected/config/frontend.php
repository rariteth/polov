<?php

// Увеличеваем время работы скрипта чтобы YiiDebugToolbarRoute успел отработать на тяжелых страницах
use argilla\ext\location\DummyLocationResolver;

if( YII_DEBUG && ((int)ini_get('max_execution_time') < 60))
  ini_set('max_execution_time', 60);

$share = require __DIR__ . '/share.php';

$config = [
  'name' => env('APP_NAME', 'argilla'),
  'defaultController' => 'index',

  'preload' => [
    'requestRedirect',
    'eventManager'
  ],

  'import' => [
    'frontend.models.*',
    'frontend.models.behaviors.*',

    'frontend.models.seo.*',
    'frontend.models.banner.*',
    'frontend.models.action.*',
    'frontend.models.blog.*',
    'frontend.models.form.*',
    'frontend.models.news.*',
    'frontend.models.contact.*',
    'frontend.models.menu.*',
    'frontend.models.menu.facade.*',
    'frontend.models.product.*',
    'frontend.models.product.*',
    'frontend.models.product.behaviors.*',
    'frontend.models.product.parameters.*',
    'frontend.models.product.showcase.*',
    'frontend.models.user.*',
    'frontend.models.info.*',
    'frontend.models.order.*',
    'frontend.models.order.components.*',
    'frontend.models.order.activeRecord.*',
    'frontend.models.order.activeRecord.payment.*',
    'frontend.models.order.activeRecord.delivery.*',
    'frontend.models.order.activeRecord.paymentSystem.*',
    'frontend.models.order.activeRecord.paymentSystem.platron.*',
    'frontend.models.order.activeRecord.paymentSystem.assist.*',
    'frontend.models.xml.*',
    'frontend.models.sitemap.*',
    'frontend.models.sitemap.generators.*',

    'frontend.components.*',
    'frontend.components.response.*',
    'frontend.components.common.*',
    'frontend.components.event.listeners.*',
    'frontend.components.validators.*',
    'frontend.components.validators.gcaptcha.*',
    'frontend.components.validators.gcaptcha.widgets.*',
    'frontend.components.redirect.*',
    'frontend.components.image.*',
    'frontend.components.form.*',
    'frontend.components.auth.*',
    'frontend.components.ar.*',
    'frontend.components.url.*',
    'frontend.components.collection.*',
    'frontend.components.collection.behaviors.*',
    'frontend.components.collection.parameter.*',
    'frontend.components.sitemap.*',
    'frontend.components.exceptions.*',
    'frontend.components.remainders.*',

    'frontend.controllers.*',
    'frontend.controllers.behaviors.*',
    'frontend.widgets.*',
    'frontend.widgets.list_view.*',
    'frontend.widgets.ajax.*',
    'frontend.widgets.basket.*',
    'frontend.forms.FormLayouts',
    'frontend.components.banner.*',
    'backend.modules.product.models.dump.*',
  ],


  'components' => [

    'errorHandler' => YII_DEBUG ? null : [
      'errorAction' => 'error/error',
    ],

    'clientScript' => [
      'class' => 'ext.mainscript.components.SClientScript',
    ],

    'assetManager' => [
      'class' => 'ext.mainscript.components.SAssetManager',
    ],

    'mainscript' => [
      'class' => 'ext.mainscript.ScriptsFactory',
      'debug' => YII_DEBUG,
      'useGulp' => true
    ],

    'user' => [
      'class' => 'FWebUser',
      'allowAutoLogin' => true,
      'loginUrl' => ['user/login'],
    ],

    'urlManager' => [
      'class' => 'FUrlManager',
      'urlFormat' => 'path',
      'useStrictParsing' => true,
      'showScriptName' => false,
    ],

    'requestRedirect' => [
      'class' => 'RequestRedirectComponent',
      'upperCaseRedirect' => true
    ],

    'meta' => [
      'class' => 'frontend.components.metatag.Meta',
    ],

    'session' => [
      'timeout' => 60 * 60 * 24 * 30, // месяц
      'cookieParams' => [
        'lifetime' => 60 * 60 * 24 * 30,
        'httponly' => true
      ]
    ],

    'log' => [
      'class' => 'CLogRouter',
      'enabled' => true,
      'routes' => [
        [
          'class' => 'CFileLogRoute',
          'levels' => 'error, warning',
        ],
        [
          'class' => 'ext.yii-debug-toolbar.YiiDebugToolbarRoute',
          'ipFilters' => ['192.168.*', '172.16.0.0/12', '127.0.0.0/16'],
          'enabled' => env('APP_DEBUG_TOOLBAR', false),
        ],
      ],
    ],

    'eauth' => [
      'class' => 'ext.eauth.EAuth',
      'popup' => true, // Use the popup window instead of redirecting.
      'cache' => false, // Cache component name or false to disable cache. Defaults to 'cache'.
      'cacheExpire' => 0, // Cache lifetime. Defaults to 0 - means unlimited.
      'services' => [
        'facebook' => [
          // register your app here: https://developers.facebook.com/apps/
          'class' => 'FacebookOAuthService',
          'client_id' => env('EAUTH_FB_CLIENT_ID'),
          'client_secret' => env('EAUTH_FB_CLIENT_SECRET'),
          'scope' => 'email,user_birthday'
        ],
        'vkontakte' => [
          // register your app here: https://vk.com/editapp?act=create&site=1
          'class' => 'VKontakteOAuthService',
          'client_id' => env('EAUTH_VK_CLIENT_ID'),
          'client_secret' => env('EAUTH_VK_CLIENT_SECRET'),
          'scope' => 'email'
        ]
      ],
    ],

    'credit' => [
      'class' => 'frontend.extensions.creditSystem.CreditSystem',
    ],

    'response' => [
      'class' => 'Response'
    ],

    'filter' => [
      'class' => 'argilla\\filter\\FilterComponent',
      'counterType' => 'elastic',
      //'type' => 'session'
      'type' => 'url',
      'middleware' => [
        argilla\ext\filterMiddleware\DumpCityMiddleware::class
      ]
    ],

    'request' => [
      'class' => 'frontend.components.filter.FilterHttpRequest',
      'autoRedirectToAlias' => true,
    ],

    'css' => [
      'class' => 'frontend.components.Css',
    ],

    'location' => array(
      'class' => \argilla\ext\location\Location::class,
      //'resolverClass' => \argilla\modules\region\components\LocationResolver::class,
      'resolverClass' => DummyLocationResolver::class,
      'defaultLocationId' => 2656
    ),

  ],

  'modules' => [
    'choosePickpoint' => [
      'class' => \argilla\modules\choosePickpoint\ChoosePickpointModule::class
    ],
    'subscribe' => [
      'class' => \argilla\modules\subscribe\SubscribeModule::class
    ],
/*    'viewCounter' => [
      'class' => \argilla\modules\viewCounter\ViewCounterModule::class
    ]*/
  ],

  'controllerMap' => [
    'retailCrm' => 'ext.retailcrm.controllers.RetailCrmController',
    'location' => \argilla\ext\location\LocationController::class,
  ],

  'params' => [
    'mode' => 'frontend',
  ],

  'sourceLanguage' => 'ru_ru',
  'language' => 'ru',
];

return \CMap::mergeArray($share, $config);
