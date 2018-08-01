<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\writer\action;

use argilla\ext\catalogExchange\writer\IWriter;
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

  /**
   * WriterAction constructor.
   *
   * @param $actionType
   * @param $writerClass
   *
   * @throws \Exception
   */
  public function __construct($actionType, $writerClass)
  {
    $this->bundle = new Bundle();
    $this->bundle->setPropertyValue('actionType', $actionType);

    $writer = new $writerClass;
    if( !($writer instanceof IWriter) )
      throw new \Exception('Класс '.$writerClass.' должен реализовывать интерфейс IWriter');

    $this->bundle->setPropertyValue('writerClass', $writerClass);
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
    return $this->bundle->getProperty('actionType');
  }

  public function getWriterClass()
  {
    return $this->bundle->getProperty('writerClass');
  }
}