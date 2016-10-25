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

  const BEFORE_RENDER = 'onBeforeRender';

  const ORDER_UPDATE = 'onOrderUpdate';

  private $config;

  public function init()
  {
    if( !isset($this->config) )
      $this->loadEventConfig();

    Yii::app()->getController()->attachEventHandler(self::BEFORE_RENDER, [$this, 'onBeforeRender']);
  }

  public function onOrderSuccess()
  {

  }

  public function onOrderUpdate()
  {

  }

  public function onBeforeRender(CEvent $event)
  {
    $this->raiseEvent(self::BEFORE_RENDER, $event);
  }

  private function loadEventConfig()
  {
    $path = GlobalConfig::instance()->frontendConfigPath.DIRECTORY_SEPARATOR.'events.php';

    if( file_exists($path) )
    {
      $this->config = require($path);

      foreach($this->config as $class => $events)
      {
        $this->loadEvents($class, $events);
      }
    }
  }

  private function loadEvents($class, $events)
  {
    foreach($events as $event => $parameters)
    {
      $controller = Yii::app()->getController();
      $action = $controller->getAction();

      if( $this->isEventAttached($parameters, $controller, $action) )
      {
        $handler = array_slice($parameters, -1, 1);
        $this->attachEventHandler(key($handler), [Yii::createComponent($class), current($handler)]);
      }
    }
  }

  private function isEventAttached($parameters, $controller, $action)
  {
    if( $parameters[0] == $controller->id || $parameters[0] === '*' )
      if( $parameters[1] == $action->id || $parameters[1] === '*' )
        return true;

    return false;
  }
}