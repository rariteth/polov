<?php

namespace argilla\core\template\functions;

use argilla\core\template\functions\abstracts\AbstractFunction;

class Count extends AbstractFunction
{
  public function apply(array $params): ?string
  {
    if( isset($params[0]) && empty($params[0]) )
      return 0;

    return count($params);
  }

  public function getName(): string
  {
    return 'count';
  }

}