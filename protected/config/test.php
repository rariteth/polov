<?php
/**
 * @var GlobalConfig $globalConfig
 */
$globalConfig = GlobalConfig::instance();


defined('YII_ENABLE_EXCEPTION_HANDLER') or define('YII_ENABLE_EXCEPTION_HANDLER', false);
defined('YII_ENABLE_ERROR_HANDLER') or define('YII_ENABLE_ERROR_HANDLER', false);

$share = require __DIR__ . '/share.php';

$config = array_replace_recursive(
  require($globalConfig->frontendConfigPath.'/frontend.php'),
  array(
    'import' => array(
      'testComponents' => 'frontend.tests.components.*',
      'testForms' => 'frontend.tests.components.form.*',
      'meta' => 'frontend.components.metatag.Meta'
    ),
    'components' => array(
      'fixture' => array(
        'class' => 'share.SFixtureManager',
        'basePath' => 'frontend.tests.fixtures',
      ),
      'request' => array(
        'class' => 'frontend.tests.components.THttpRequest'
      ),
      'user' => array(
        'class' => 'TWebUser',
        'allowAutoLogin' => true,
        'loginUrl' => '/user/login'
      ),
      'cache' => [
        'class' => 'system.caching.CDummyCache',
      ],
    ),
    'params' => array(
      'mode' => 'test'
    )
  )
);

unset($config['components']['log']);

setTestDbName($config);

return \CMap::mergeArray($share, $config);