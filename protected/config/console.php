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

    'wine' => [
      'class' => 'system.db.CDbConnection',
      'connectionString'   => 'mysql:host=localhost;dbname=wine',
      'username'           => 'prog',
      'password'           => '123',
      'charset'            => 'utf8',
    ],

    /*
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
    */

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
  ),

  'params' => array(
    'mode' => 'console'
  )
);

$config['commandMap'] = array(
  'migrate' => array(
    'class' => 'frontend.commands.components.SMigrateCommand',
    'migrationTable' => $config['components']['db']['tablePrefix'].'migration',
  ),
  'cackle' => array(
    'class' => 'frontend.extensions.cackle.commands.CackleCommand',
  ),
  'reatalcrm' => ['class' => 'frontend.extensions.retailcrm.commands.RetailCrmCommand'],
);

return $config;