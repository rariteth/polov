<?php

namespace argilla\modules\gift;

use argilla\modules\gift\components\events\GiftEventHandler;
use argilla\modules\gift\controllers\BGiftController;
use EventManager;
use Yii, BModule;

Yii::import('backend.components.BModule');

class GiftModule extends BModule
{
  public $name = 'Подарки';

  public $defaultController = BGiftController::class;

  public $showInMenu = true;

  public $controllerNamespace = 'argilla\modules\gift\controllers';
/*
  public $frontendControllerMap = [
    'gift' => ProjectController::class
  ];*/

  public function init()
  {
    if( Yii::app() instanceof \FApplication )
    {
      Yii::app()->eventManager->attach(EventManager::ORDER_MAKE, new GiftEventHandler());
    }

    parent::init();
  }
}