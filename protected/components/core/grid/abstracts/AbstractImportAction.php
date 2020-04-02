<?php

namespace argilla\core\grid\abstracts;

abstract class AbstractImportAction extends \CAction
{
  public function getController(): ImportGridControllerInterface
  {
    $controller = parent::getController();

    if( !($controller instanceof ImportGridControllerInterface)  )
      throw new \RuntimeException('Для работы с импортом контроллер должен иметь интерфейс ImportGridControllerInterface');

    return $controller;
  }
}