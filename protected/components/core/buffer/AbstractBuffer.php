<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\buffer;

abstract class AbstractBuffer implements InterfaceBuffer
{
  protected $maxSize;

  protected $data = [];

  protected $callback;

  protected $callbackParameters;

  public function __construct($maxSize)
  {
    $this->maxSize = $maxSize;
  }

  public final function add($data)
  {
    $this->data[] = $data;

    if( $this->isFull() )
      $this->raiseEventOnFull();
  }

  public final function addList(array $data)
  {
    foreach($data as $datum)
    {
      $this->add($datum);
    }
  }

  public final function setOnFullEventHandler($callback, $callbackParameters = [])
  {
    $this->callback = $callback;
    $this->callbackParameters = $callbackParameters;
  }

  public final function raiseEventOnFull()
  {
    if( empty($this->data) )
      return;

    $parameters = array_merge(array('data' => $this->data), $this->callbackParameters);
    call_user_func_array($this->callback, $parameters);
    $this->clear();
  }

  protected final function clear()
  {
    $this->data = [];
  }

  protected abstract function isFull();
}