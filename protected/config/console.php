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
    'class' => 'frontend.commands.components.SMigrateCommand',
    'migrationTable' => $config['components']['db']['tablePrefix'].'migration',
  ),
  'cackle' => array(
    'class' => 'frontend.extensions.cackle.commands.CackleCommand',
  ),
  'reatalcrm' => ['class' => 'frontend.extensions.retailcrm.commands.RetailCrmCommand'],
  'es' => ['class' => 'frontend.extensions.elasticSearch.commands.ElasticSearchCommand'],
  'contentProcessing' => ['class' => 'oboima\\command\\ContentProcessingCommand']
];

return $config;

