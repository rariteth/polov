<?php

namespace argilla\modules\remainder;

use Yii, BModule;
use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\modules\remainder\commands\DumpUpdateCommand;

Yii::import('backend.components.BModule');

class RemainderModule extends BModule implements UseConsoleCommand
{
  public $enabled = true;

  public $defaultController = \argilla\modules\remainder\controllers\BWarehouseController::class;

  public $name = 'Остатки по складам';

  public $controllerNamespace = 'argilla\modules\remainder\controllers';

  public $showInMenu = false;

  /** @var RemainderConfig */
  public $config;

  protected function preinit()
  {
    $this->config = RemainderConfig::getInstance();
    parent::preinit();
  }

  public function getConsoleCommandList()
  {
    return [
      'dumpUpdate' => ['class' => DumpUpdateCommand::class]
    ];
  }
}