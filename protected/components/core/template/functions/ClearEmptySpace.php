<?php

namespace argilla\core\template\functions;


use argilla\core\template\functions\abstracts\AbstractFunction;

class ClearEmptySpace extends AbstractFunction
{
  public function apply(array $params): ?string
  {
    return trim(implode('', $params), ' ');
  }

  public function getName(): string
  {
    return 'clear_empty_space';
  }
}