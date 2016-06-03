<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractBuffer implements InterfaceBuffer
{
  protected $maxSize;

  protected $data;

  protected $callback;

  public function __construct($maxSize)
  {
    $this->maxSize = $maxSize;
  }

  public final function add($data)
  {
    $this->data[] = $data;

    if( $this->isFull() )
      $this->riseEventOnFull();
  }

  public final function setOnFullEventHandler($callback)
  {
    $this->callback = $callback;
  }

  public final function riseEventOnFull()
  {
    call_user_func_array($this->callback, array('data' => $this->data));
    $this->clear();
  }

  protected final function clear()
  {
    $this->data = array();
  }

  protected abstract function isFull();
}