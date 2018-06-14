<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\reader;

use Iterator;

class Reader implements IReader
{
  protected $iterator;

  protected $data;

  /**
   * @var ICallable
   */
  protected $callable;

  final function setIterator(Iterator $iterator)
  {
    $this->iterator = $iterator;
  }

  final function setOnReadCallback(ICallable $callable)
  {
    $this->callable = $callable;
  }

  final function run()
  {
    $this->start();
    foreach($this->iterator as $index => $item)
    {
      $this->read($index, $item);
    }
    $this->end();
  }

  protected function read($index, $item)
  {
    $bundle = new Bundle();
    $bundle->addItem($item);

    $this->callable->call($bundle);
  }

  protected function start()
  {

  }

  protected function end()
  {

  }
}