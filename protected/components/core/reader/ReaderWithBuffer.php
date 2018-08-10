<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\reader;

use argilla\core\buffer\Buffer;
use Traversable;

class ReaderWithBuffer implements IReader
{
  private $buffer;

  private $reader;

  private $readCallback;

  public function __construct($bufferSize = 1000)
  {
    $this->buffer = new Buffer($bufferSize);
    $this->reader = new Reader();
  }

  final function setIterator(Traversable $iterator)
  {
    $this->reader->setIterator($iterator);
  }

  final function setOnReadCallback(ICallable $callable)
  {
    $this->readCallback = function($data) use($callable) {
      $bundle = new Bundle();
      $bundle->setItems($data);
      $callable->call($bundle);
    };
  }

  public function run()
  {
    $this->buffer->setOnFullEventHandler($this->readCallback);

    $callable = new CallableClass();
    $callable->setCallable(function (Bundle $bundle) {
      $this->buffer->add($bundle->getItem());
    });

    $this->reader->setOnReadCallback($callable);
    $this->reader->run();

    $this->buffer->raiseEventOnFull();
  }
}