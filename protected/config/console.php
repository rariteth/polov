<?php
defined('YII_DEBUG') or define('YII_DEBUG', false);

$share = require __DIR__ . '/share.php';

$config = [

  'name' => 'Console Application',
  'preload' => ['log', 'eventManager'],
  'sourceLanguage' => 'ru_ru',
  'language' => 'ru',

  'import' => [
    'frontend.components.cli.*',
    'frontend.commands.components.*'
  ],

  'components' => [
    
    'cache' => [
      'class' =>  'system.caching.CDummyCache',
    ],

    'log' => [
      'class' => 'CLogRouter',
      'routes' => [
        [
          'class' => 'CFileLogRoute',
          'levels' => 'error, warning',
        ],
      ],
    ],

    'eventManager' => [
      'class' => 'frontend.components.event.EventManager',
    ],

    'notification' => [
      'class' => 'frontend.share.SNotification',
    ],
  ],

  'params' => [
    'mode' => 'console',
  ],
];

$config = \CMap::mergeArray($share, $config);

$config['commandMap'] = [
  'migrate' => array(
    'class' => 'frontend.commands.components.'.SMigrateCommand::class,
    'migrationTable' => $config['components']['db']['tablePrefix'].'migration',
  ),
  'migratemodule' => array(
    'class' => 'frontend.commands.'.MigrateModuleCommand::class,
    'migrationTable' => $config['components']['db']['tablePrefix'].'migration_modules',
  ),
  'cackle' => array(
    'class' => 'frontend.extensions.cackle.commands.CackleCommand',
  ),
  'retailcrm' => ['class' => 'frontend.extensions.retailcrm.commands.RetailCrmCommand'],
];

return $config;

