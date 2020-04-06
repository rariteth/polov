<?php

namespace argilla\core\grid\actions;

use argilla\core\grid\abstracts\AbstractImportAction;
use Yii, ViewHelper, Utils;

class CreateImportFileAction extends AbstractImportAction
{
  public function run()
  {
    $grid = $this->getController()->createGrid();

    Yii::app()->attachEventHandler('onEndRequest', function ($even) use ($grid) {
      ViewHelper::showFlash('Создание файла с данными началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(30);
      Utils::useDummyLogger();

      $grid->import();
    });

    $this->getController()->redirect($this->getController()->getBackUrl());
  }
}