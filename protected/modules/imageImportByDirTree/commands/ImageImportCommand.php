<?php
namespace argilla\modules\imageImportByDirTree\commands;

use argilla\modules\imageImportByDirTree\components\Import;
use Yii, AbstractImportCommand;

Yii::import('frontend.commands.components.AbstractImportCommand');

class ImageImportCommand extends AbstractImportCommand
{
  public $logFileName = 'image_import_by_dir_tree.log';

  public function actionImport()
  {
    $import = new Import();
    $import->run();
  }
}