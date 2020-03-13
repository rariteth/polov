<?php

namespace argilla\core\template\functions;


use argilla\core\template\functions\abstracts\AbstractFunction;

class Declension extends AbstractFunction
{
  public function apply(array $params): ?string
  {
    if( empty($params[1]) )
      return '';

    return \Utils::plural($params[1], $params[0]);
  }

  public function getName(): string
  {
    return 'declension';
  }

}