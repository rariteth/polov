<?php
/**
 * @var GlobalConfig $globalConfig
 */
$globalConfig = GlobalConfig::instance();

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', 3);
defined('YII_ENABLE_ERROR_HANDLER') or define('YII_ENABLE_ERROR_HANDLER', true);

if( YII_DEBUG )
{
  // Уселичиваем время работы скрипта чтобы YiiDebugToolbarRoute успел отработать на тяжелых страницах
  if( intval(ini_get('max_execution_time')) < 60 )
    ini_set('max_execution_time', 60);
}

return array_merge_recursive(array(
  'basePath' => $globalConfig->frontendPath,
  'name' => 'gitinvest.ru',
  'defaultController' => 'index',
  'preload' => array('requestRedirect', 'eventManager'),

  'aliases' => array(
    'backend' => $globalConfig->backendPath,
    'frontend' => $globalConfig->frontendPath,
  ),

  'import' => array(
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
    'frontend.models.product.*',
    'frontend.models.product.*',
    'frontend.models.product.behaviors.*',
    'frontend.models.product.parameters.*',
    'frontend.components.filter.components.FilterPagination',
    'frontend.models.product.showcase.*',
    'frontend.models.user.*',
    'frontend.models.info.*',
    'frontend.models.order.*',
    'frontend.models.order.components.*',
    'frontend.models.order.payment.*',
    'frontend.models.order.delivery.*',
    'frontend.models.order.paymentSystem.*',
    'frontend.models.order.paymentSystem.platron.*',
    'frontend.models.order.paymentSystem.assist.*',
    'frontend.models.xml.*',
    'frontend.models.sitemap.*',
    'frontend.models.sitemap.generators.*',

    'frontend.components.*',
    'frontend.components.response.*',
    'frontend.components.common.*',
    'frontend.components.event.listeners.*',
    'frontend.components.validators.*',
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
  ),

  'modules' => array(
    'score',
  ),

  'components' => array(
    'db' => array_replace_recursive(require($globalConfig->frontendConfigPath.'/db.php'),
      array(
        'enableProfiling' => YII_DEBUG,
        'enableParamLogging' => YII_DEBUG,
      )
    ),

    'clientScript' => array(
      'class' => 'ext.mainscript.components.SClientScript',
    ),

    'assetManager' => array(
      'class' => 'ext.mainscript.components.SAssetManager',
    ),

    'mainscript' => array(
      'class' => 'ext.mainscript.ScriptsFactory',
      'debug' => YII_DEBUG,
      'useGulp' => true
    ),

    'user' => array(
      'class' => 'FWebUser',
      'allowAutoLogin' => true,
      'loginUrl' => '/user/login'
    ),

    'urlManager' => array(
      'class' => 'FUrlManager',
      'urlFormat' => 'path',
      'useStrictParsing' => true,
      'showScriptName' => false,
    ),

    'requestRedirect' => array(
      'class' => 'RequestRedirectComponent',
    ),

    'meta' => array(
      'class' => 'frontend.components.metatag.Meta',
    ),

    'eventManager' => [
      'class' => 'frontend.components.event.EventManager',
    ],

    'session' => [
      'timeout' => 60 * 60 * 24 * 30, // месяц
      'cookieParams' => [
        'lifetime' => 60 * 60 * 24 * 30
      ]
    ],

    'log' => array(
      'class' => 'CLogRouter',
      'enabled' => true,
      'routes' => array(
        array(
          'class' => 'CFileLogRoute',
          'levels' => 'error, warning',
        ),
        array(
          'class' => 'ext.yii-debug-toolbar.YiiDebugToolbarRoute',
          'ipFilters' => array('192.168.*'),
          'enabled' => YII_DEBUG && isset($_COOKIE['YII_DEBUG']),
        ),
      ),
    ),

    'cache' => array(
      'class' => 'system.caching.CDummyCache',
    ),

    'location' => array(
      'class' => 'argilla\\ext\\location\\Location',
      'resolverClass' => 'argilla\\ext\\dadata\\LocationResolver',
      'defaultLocationId' => '0c5b2444-70a0-4932-980c-b4dc0d3f02b5'
    ),

    'promo' => array(
      'class' => 'frontend.extensions.promoCode.PromoManager'
    ),

    'eauth' => array(
      'class' => 'ext.eauth.EAuth',
      'popup' => true, // Use the popup window instead of redirecting.
      'cache' => false, // Cache component name or false to disable cache. Defaults to 'cache'.
      'cacheExpire' => 0, // Cache lifetime. Defaults to 0 - means unlimited.
      'services' => require(__DIR__.'/oauth.php'),
    ),

    'cackle' => array(
      'class' => 'ext.cackle.Cackle',
    ),

    'credit' => array(
      'class' => 'frontend.extensions.creditSystem.CreditSystem',
    ),

    'tagmanager' => array(
      'class' => 'argilla\\ext\\tagmanager\\GoogleTagManager',
      'uid' => 'GTM-MJ649SX',
      'disabled' => false,
    ),

    'response' => [
      'class' => 'Response'
    ],

    'filter' => [
      'class' => 'argilla\\filter\\FilterComponent',
      'counterType' => 'facet',
      'type' => 'session'
    ]
  ),

  'controllerMap' => array(
    'retailCrm' => 'ext.retailcrm.controllers.RetailCrmController',
    'location' => 'argilla\\ext\\location\\LocationController'
    //'promoCode' => 'frontend.extensions.promoCode.PromoCodeController',
    //'exportOrder' => 'frontend.extensions.exportOrders.controllers.ExportOrderController',
    //'creditSystem' => 'frontend.extensions.creditSystem.controllers.CreditController'
  ),

  'params' => array(
    'mode' => 'frontend',
    'salt' => 'FKTZtKaWf2OeeEiDXb3AYMrlRknBKhAf',
    'yandexSearchId' => '2193125'
  ),

  'sourceLanguage' => 'ru_ru',
  'language' => 'ru',
), require($globalConfig->frontendConfigPath.'/share.php'));