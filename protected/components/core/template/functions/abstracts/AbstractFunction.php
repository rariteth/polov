<?php

namespace argilla\core\template\functions\abstracts;

abstract class AbstractFunction implements TemplateFunctionInterface
{
  protected $allVariables;

  public function setAllVariables(array $variables)
  {
    $this->allVariables = $variables;
  }
}