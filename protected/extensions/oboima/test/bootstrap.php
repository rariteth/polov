<?php
defined('YII_DEBUG') or define('YII_DEBUG', false);
//error_reporting(E_ALL&~E_NOTICE&~E_WARNING);
require __DIR__ . '/../../../config/bootstrap.php';

$globalConfig = GlobalConfig::instance();

require_once($globalConfig->frontendPath.'/tests/components/FTestApplication.php');
$config = require_once($globalConfig->frontendConfigPath.'/test.php');
$app = new FTestApplication($config);
