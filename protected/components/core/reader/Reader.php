<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\reader;

use Traversable;

class Reader implements IReader
{
  protected $iterator;

  protected $data;

  /**
   * @var ICallable
   */
  protected $callable;

  final function setIterator(Traversable $iterator)
  {
    $this->iterator = $iterator;
  }

  final function setOnReadCallback(ICallable $callable)
  {
    $this->callable = $callable;
  }

  final function run()
  {
    foreach($this->iterator as $index => $item)
    {
      $this->read($index, $item);
    }
  }

  protected function read($index, $item)
  {
    $bundle = new Bundle();
    $bundle->addItem($item);

    $this->callable->call($bundle);
  }
}