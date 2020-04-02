<?php

namespace argilla\core\grid\actions;

use argilla\core\grid\abstracts\AbstractImportAction;

class CreateImportFileAction extends AbstractImportAction
{
  public function run()
  {
    $grid = $this->getController()->createGrid();
    $grid->import();
    $this->getController()->redirect($this->getController()->getBackUrl());
  }
}