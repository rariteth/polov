<?php

namespace argilla\modules\imageImportByDirTree;

use argilla\modules\imageImportByDirTree\commands\ImageImportCommand;
use Yii, BModule;
use argilla\core\module\interfaces\UseConsoleCommand;

Yii::import('backend.components.BModule');

class ImageImportByDirTreeModule extends BModule implements UseConsoleCommand
{
  public $enabled = true;

  public $showInMenu = false;

  public function getConsoleCommandList()
  {
    return [
      'imageImport' => ['class' => ImageImportCommand::class]
    ];
  }
}