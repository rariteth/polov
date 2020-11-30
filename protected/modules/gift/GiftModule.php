<?php

namespace argilla\modules\gift;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\modules\gift\commands\GiftCommand;
use argilla\modules\gift\components\events\GiftEventHandler;
use argilla\modules\gift\components\events\GiftOrderEventHandler;
use argilla\modules\gift\controllers\BGiftController;
use EventManager;
use Yii, BModule;

Yii::import('backend.components.BModule');

class GiftModule extends BModule implements UseConsoleCommand
{
  public $name = 'Подарки';

  public $defaultController = BGiftController::class;

  public $showInMenu = true;

  //public $controllerNamespace = 'argilla\modules\gift\controllers';

  public function init()
  {
    if( Yii::app() instanceof \FApplication )
    {
      Yii::app()->eventManager->attach(EventManager::ORDER_MAKE, new GiftEventHandler());
      Yii::app()->eventManager->attach(EventManager::ORDER_BEFORE_CREATE, new GiftOrderEventHandler());
    }

    parent::init();
  }

  public function getConsoleCommandList()
  {
    return [
      'gift' => ['class' => GiftCommand::class]
    ];
  }
}