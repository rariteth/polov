<?php
namespace argilla\core\arr;

use Closure;

class ArrayFilterThroughCallback implements ArrayFilterInterface
{
  private $callback;

  public function __construct(callable $callback)
  {
    $this->callback = $callback;
  }

  public function filter(array &$array): void
  {
    call_user_func_array($this->callback, [&$array]);
  }
}