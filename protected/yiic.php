<?php
defined('YII_DEBUG') or define('YII_DEBUG', false);

// fix for fcgi
defined('STDIN') or define('STDIN', fopen('php://stdin', 'r'));

require __DIR__ . '/config/bootstrap.php';

$config = __DIR__ . '/config/console.php';

if(isset($config))
{
  $app=Yii::createConsoleApplication($config);
  $app->commandRunner->addCommands(YII_PATH.'/cli/commands');
}
else
  $app=Yii::createConsoleApplication(array('basePath'=>dirname(__FILE__).'/cli'));

$env=@getenv('YII_CONSOLE_COMMANDS');
if(!empty($env))
  $app->commandRunner->addCommands($env);

$app->run();