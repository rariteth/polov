<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ArgillaEvents extends CComponent
{
  const ORDER_SUCCESS = 'onOrderSuccess';

  public function init()
  {
    $this->setDefaultHandlers();
    $this->loadEventConfig();
  }

  public function onOrderSuccess(EventOrder $event)
  {
  }

  private function loadEventConfig()
  {
    $configPath = GlobalConfig::instance()->frontendConfigPath.DIRECTORY_SEPARATOR.'events.php';
    if( file_exists($configPath) )
    {
      $config = require($configPath);

      foreach($config as $classPath => $events)
      {
        Yii::import($classPath);

        $className = strpos($classPath, '.') !== false ? substr($classPath, strrpos($classPath, '.') + 1) : $classPath;

        foreach($events as $event => $handler)
        {
          if( is_numeric($event) )
            $event = $handler;

          $this->attachEventHandler($event, [$className, $handler]);
        }
      }
    }
  }

  private function setDefaultHandlers()
  {
    $this->attachEventHandler(self::ORDER_SUCCESS, [$this, 'onOrderSuccess']);
  }
}