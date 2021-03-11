<?php

namespace argilla\modules\productExportImport;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\modules\productExportImport\commands\ImportExportCommand;
use argilla\modules\productExportImport\controllers\BProductExportController;
use Yii, BModule;

Yii::import('backend.components.BModule');

class ProductExportImportModule extends BModule implements UseConsoleCommand
{
  public $defaultController = BProductExportController::class;

  public $name = 'Экспорт/импорт продуктов';

  public $showInMenu = false;

  public $controllerNamespace = 'argilla\modules\productExportImport\controllers';

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }

  public function getConsoleCommandList()
  {
    return ['imp' => ['class' => ImportExportCommand::class]];
  }
}