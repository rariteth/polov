<?php

namespace argilla\core\grid\actions;

use argilla\core\grid\abstracts\AbstractImportAction;

class DownloadImportedFileAction extends AbstractImportAction
{
  public function run()
  {
    $this->getController()->createGrid()->download();
  }
}