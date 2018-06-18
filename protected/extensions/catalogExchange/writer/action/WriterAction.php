<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\writer\action;

use argilla\ext\reader\Bundle;

class WriterAction implements IWriteAction
{
  const TYPE_INSERT = 'insert';

  const TYPE_UPDATE = 'update';

  const TYPE_DELETE = 'delete';

  /**
   * @var Bundle
   */
  private $bundle;

  public function __construct($type)
  {
    $this->bundle =  new Bundle();;
    $this->bundle->setPropertyValue('type', $type);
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

  public function getType()
  {
    return $this->bundle->getProperty('type');
  }
}