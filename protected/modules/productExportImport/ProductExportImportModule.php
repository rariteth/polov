<?php

namespace argilla\modules\productExportImport;

use argilla\modules\productExportImport\controllers\BProductExportImport;
use Yii, BModule;

Yii::import('backend.components.BModule');

class ProductExportImportModule extends BModule
{
  public $defaultController = BProductExportImport::class;

  public $name = 'Экспорт/импорт продуктов';

  public $showInMenu = false;

  public $controllerNamespace = 'argilla\modules\productExportImport\controllers';

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }
}