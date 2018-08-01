<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\writer\actionScope;

use argilla\ext\catalogExchange\writer\IWriterAction;
use argilla\ext\reader\Bundle;

class ActionScope implements IActionScope
{
  const TYPE_INSERT = 'insert';

  const TYPE_UPDATE = 'update';

  const TYPE_DELETE = 'delete';

  private static $actionClassProperty = 'actionClass';

  private static $actionTypeProperty = 'actionType';

  /**
   * @var Bundle
   */
  private $bundle;

  /**
   * ActionScope constructor.
   *
   * @param $actionType
   * @param $actionClass
   *
   * @throws \Exception
   */
  public function __construct($actionType, $actionClass)
  {
    $this->bundle = new Bundle();
    $this->bundle->setPropertyValue(self::$actionTypeProperty, $actionType);

    $writer = new $actionClass;
    if( !($writer instanceof IWriterAction) )
      throw new \Exception('Класс '.$actionClass.' должен реализовывать интерфейс IWriterAction');

    $this->bundle->setPropertyValue(self::$actionClassProperty, $actionClass);
  }

  public function addItem($item)
  {
    $this->bundle->addItem($item);
  }

  public function getItems()
  {
    return $this->bundle->getItems();
  }

  public function isEmpty()
  {
    return $this->bundle->count() == 0;
  }

  public function getActionType()
  {
    return $this->bundle->getProperty(self::$actionTypeProperty);
  }

  public function getActionClass()
  {
    return $this->bundle->getProperty(self::$actionClassProperty);
  }
}