<?php

namespace argilla\core\template\functions\abstracts;

interface TemplateFunctionInterface
{
  public function apply(array $params): ?string;

  public function getName(): string;

  public function setAllVariables(array $variables);
}