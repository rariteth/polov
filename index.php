<?php

/*if(!empty($_REQUEST['realip'])){
  require __DIR__.'/sxgeo/getgeo.php';
  die();
}*/

require __DIR__.'/protected/config/bootstrap.php';

if( YII_DEBUG )
{
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
}
else
{
  error_reporting(0);
  ini_set('display_errors', 0);
}


require __DIR__.'/protected/components/FApplication.php';
$config = require __DIR__.'/protected/config/frontend.php';
(new FApplication($config))->run();


?>
