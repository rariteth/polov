<?php
/**
 * @var GlobalConfig $globalConfig
 */
$globalConfig = GlobalConfig::instance();

$config = array(
  'basePath' => $globalConfig->frontendPath,
  'name' => 'Console Application',
  'preload' => array('log', 'eventManager'),

  'aliases' => array(
    'backend' => $globalConfig->backendPath,
    'frontend' => $globalConfig->frontendPath,
  ),

  'import' => array(
    'frontend.components.cli.*',
    'frontend.commands.components.*'
  ),

  'components' => array(
    'db' => require($globalConfig->frontendConfigPath.'/db.php'),

    'dbMssql' => array(
      'class' => 'system.db.CDbConnection',
      'connectionString' => 'odbc:MSSQLServer',
      'driverMap' => array(
        'odbc' => 'CMssqlSchema'
      ),
      'username' => 'imagazin',
      'password' => 'cEgthrjyytrnjH',
      'charset' => 'utf8',
    ),

    'log' => array(
      'class' => 'CLogRouter',
      'routes' => array(
        array(
          'class' => 'CFileLogRoute',
          'levels' => 'error, warning',
        ),
      ),
    ),

    'format' => array(
      'class' => 'frontend.share.formatters.SFormatter',
      'datetimeFormat' => 'd.m.Y H:i:s',
      'dateFormat' => 'd.m.Y',
      'timeFormat' => 'H:i:s',
      'numberFormat' => array(
        'decimals' => 0,
        'decimalSeparator' => ',',
        'thousandSeparator' => ' '
      )
    ),

    'eventManager' => [
      'class' => 'frontend.components.event.EventManager',
    ],

    'notification' => [
      'class' => 'frontend.share.SNotification',
    ],
  ),

  'params' => [
    'mode' => 'console',
  ],

  'sourceLanguage' => 'ru_ru',
  'language' => 'ru'
);

$config['commandMap'] = [
  'migrate' => array(
    'class' => 'frontend.commands.components.SMigrateCommand',
    'migrationTable' => $config['components']['db']['tablePrefix'].'migration',
  ),
  'cackle' => array(
    'class' => 'frontend.extensions.cackle.commands.CackleCommand',
  ),
  'reatalcrm' => ['class' => 'frontend.extensions.retailcrm.commands.RetailCrmCommand'],
  'burnOffScore' => ['class' => 'frontend.modules.score.commands.BurnScoreCommand'],
  'mailTemplate' => ['class' => 'frontend.extensions.mailTemplateGenerator.commands.GenerateTemplateCommand'],
  'es' => ['class' => 'frontend.extensions.elasticSearch.commands.ElasticSearchCommand'],
  'refreshSetInfo' => ['class' => 'argilla\\ext\\set\\RefreshSetInfoCommand'],
  'checkEurowineProduct' => ['class' => 'frontend.extensions.eurowine.CheckEurowineProduct'],
  'updateBottleCount' => ['class' => 'frontend.extensions.eurowine.UpdateBottleCountInBoxCommand']
];

return $config;