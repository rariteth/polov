<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\reader;

class CallableClass implements ICallable
{
  private $callback;

  public function setCallable(callable $callback)
  {
    $this->callback = $callback;

    return $this;
  }

  public function call(Bundle $bundle)
  {
    call_user_func($this->callback, $bundle);
  }
}