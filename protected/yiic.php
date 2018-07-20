<?php
defined('YII_DEBUG') or define('YII_DEBUG', false);

require __DIR__ . '/config/bootstrap.php';

$config = __DIR__ . '/config/console.php';

require dirname(__DIR__) . '/vendor/yiisoft/yii/framework/yiic.php';