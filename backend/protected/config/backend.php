<?php
/**
 * @var GlobalConfig $globalConfig
 */
$globalConfig = GlobalConfig::instance();

$share  = require __DIR__ . '/../../../protected/config/share.php';

$config = [
  'name' => 'backend',
  'basePath' => $globalConfig->backendPath,
  'controllerPath' => $globalConfig->backendPath.'/controllers',
  'viewPath' => $globalConfig->backendPath.'/views',
  'runtimePath' => $globalConfig->backendPath.'/runtime',
  'defaultController' => 'base',

  'aliases' => [
    'backend' => $globalConfig->backendPath,
    'frontend' => $globalConfig->frontendPath,
    'upload' => 'frontend.extensions.upload',
    'bootstrap' => 'frontend.extensions.bootstrap',
  ],

  'import' => [
    'backend.models.*',
    'backend.models.behaviors.*',
    'backend.components.*',
    'backend.components.actions.*',
    'backend.components.events.*',
    'backend.components.auth.*',
    'backend.components.db.*',
    'backend.components.test.*',
    'backend.components.interfaces.*',
    'backend.controllers.*',
    'backend.widgets.*',
    'backend.widgets.grid.*',
    'backend.widgets.form.*',
    'backend.modules.rbac.components.*',
    'backend.modules.rbac.models.*',
    'backend.modules.menu.components.*',

    'ext.*',
    'ext.jtogglecolumn.*',
    'ext.wysiwyg.*',
    'ext.upload.components.*',
    'ext.upload.models.*',
    'ext.upload.grid.*',
    'ext.upload.*',
    'ext.onflyedit.*',

    'ext.bootstrap.widgets.TbAlert'
  ],

  'modules' => [
    'gii' => [
      'generatorPaths' => ['bootstrap.gii', 'backend.gii.generators'],
      'class' => 'system.gii.GiiModule',
      'password' => '123',
      'ipFilters' => ['192.168.*', '172.16.0.0/12', '127.0.0.0/16', '172.20.*'],
    ],
  ],

  'controllerMap' => [
    'processDispatcher' => argilla\core\process\ProcessDispatcherController::class,
    'filterAttribute' => 'backend.modules.product.components.filterAttributesHelper.FilterAttributeController',
    'alert' => backend\components\alert\AlertController::class
  ],

  'components' => [

    'cache' => [
      'class' =>  'system.caching.CDummyCache',
    ],


    'alert' => [
      'class' => backend\components\alert\Alert::class
    ],

    'session' => [
      'cookieParams' => [
        'httponly' => true
      ]
    ],

    'user' => [
      'allowAutoLogin' => true,
      'loginUrl' => ['/'],
    ],

    'authManager' => [
      'class' => 'CDbAuthManager',
      'connectionID' => 'db',
      'itemTable' => '{{auth_item}}',
      'itemChildTable' => '{{auth_item_child}}',
      'assignmentTable' => '{{auth_assignment}}',
      'defaultRoles' => [
        'base',
        'help:help'
      ]
    ],

    'clientScript' => [
      'class' => 'ext.mainscript.components.SClientScript',
      'coreScriptPosition' => 0,
      'packages' => [
        'jquery' => [
          'baseUrl' => 'js/adminlte/',
          'js' => ['jquery.min.js', 'jquery-ui.min.js'],
        ],
      ],
    ],

    'assetManager' => [
      'class' => 'ext.mainscript.components.SAssetManager',
    ],

    'mainscript' => [
      'class' => 'ext.mainscript.ScriptsFactory',
      'debug' => YII_DEBUG,
      'mode'  => 'backend',
    ],

    'urlManager' => [
      'urlFormat' => 'path',
      'showScriptName' => false,
      'rules' => [
        '<module:\w+>/<submodule:\w+>/<controller:\w+>/<action:\w+>/<id:\d+>' => '<module>/<submodule>/<controller>/<action>',
        '<module:\w+>/<controller:\w+>/<action:\w+>/<id:\d+>' => '<module>/<controller>/<action>',
        'remainder/warehouse/update/<id:[^\/]+>' => 'remainder/warehouse/update',
        '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
        '<controller:\w+>/<id:\d+>' => '<controller>/view',
        '<module:\w+>/<submodule:\w+>/<controller:\w+>/<action:\w+>' => '<module>/<submodule>/<controller>/<action>',
        '<module:\w+>/<controller:\w+>/<action:\w+>' => '<module>/<controller>/<action>',
        '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
      ],
    ],

    'bootstrap' => [
      'class' => 'ext.bootstrap.components.Bootstrap',
    ],

    'menu' => [
      'class' => 'BackendMenuComponent'
    ],

    'breadcrumbs' => [
      'class' => 'BBreadcrumbsManager',
    ],

    'errorHandler' => YII_DEBUG ? null : [
      'errorAction' => 'base/error',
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
          'enabled'   => env('APP_BACKEND_DEBUG_TOOLBAR', false),
        ],
      ],
    ],
  ],

  'params' => [
    'adminEmail' => 'glagolev@shogo.ru',
    // backend|console|test
    'mode' => 'backend',
  ],

  'sourceLanguage' => 'ru_ru',
  'language' => 'ru',

];

return \CMap::mergeArray($share, $config);