<?php
defined('YII_DEBUG') or define('YII_DEBUG', false);

// fix for fcgi
defined('STDIN') or define('STDIN', fopen('php://stdin', 'r'));

require __DIR__ . '/config/bootstrap.php';

$config = __DIR__ . '/config/console.php';

$app = Yii::createConsoleApplication($config);
$app->commandRunner->addCommands(YII_PATH.'/cli/commands');

$env=@getenv('YII_CONSOLE_COMMANDS');
if(!empty($env))
  $app->commandRunner->addCommands($env);


$app->attachEventHandler('onBeginRequest', function (){
  $moduleManager = new \argilla\core\module\ModuleManager();
  $moduleManager->registerConsoleCommands();
});
$app->run();