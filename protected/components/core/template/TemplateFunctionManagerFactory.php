<?php

namespace argilla\core\template;

class TemplateFunctionManagerFactory
{
  public static function factory(): TemplateFunctionManager
  {
    $manager = new TemplateFunctionManager;
    $manager->registerFunction(new \argilla\core\template\functions\ClearIf());
    $manager->registerFunction(new \argilla\core\template\functions\Declension());
    $manager->registerFunction(new \argilla\core\template\functions\Count());

    return $manager;
  }
}