<?php
namespace argilla\core\arr;

use Closure;

class ArraySortThroughCallback implements ArraySortInterface
{
  private $callback;

  public function __construct(callable $callback)
  {
    $this->callback = $callback;
  }

  public function sort(array &$array): void
  {
    call_user_func_array($this->callback, [&$array]);
  }
}