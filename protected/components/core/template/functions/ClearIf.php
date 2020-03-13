<?php
namespace argilla\core\template\functions;

use argilla\core\template\functions\abstracts\AbstractFunction;

class ClearIf extends AbstractFunction
{
  public function apply(array $params): ?string
  {

    return empty(trim(array_shift($params)))? '' : implode('', $params);
  }

  public function getName(): string
  {
    return 'clear_if';
  }

}