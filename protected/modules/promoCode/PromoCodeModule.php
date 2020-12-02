<?php

namespace argilla\modules\promoCode;

use argilla\ext\retailCrm\handlers\Events;
use argilla\modules\promoCode\components\events\PromoCodeEventHandler;
use argilla\modules\promoCode\components\events\RetailCrmMakeOrderHandler;
use argilla\modules\promoCode\components\PromoManager;
use argilla\modules\promoCode\controllers\BPromoCodeController;
use argilla\modules\promoCode\controllers\PromoCodeController;
use EventManager;
use Yii, BModule;

Yii::import('backend.components.BModule');

class PromoCodeModule extends BModule
{
  public $defaultController = BPromoCodeController::class;

  public $name = 'Промо коды';

  public $showInMenu = false;

  public $controllerNamespace = 'argilla\modules\promoCode\controllers';

  public $frontendControllerMap = [
    'promoCode' => PromoCodeController::class
  ];

  public function init()
  {
    if( Yii::app() instanceof \FApplication )
    {
      // Инициализация компонента приложения promo
      $promo = Yii::createComponent(['class' => PromoManager::class]);
      Yii::app()->setComponent('promo', $promo);
      Yii::app()->eventManager->attach(EventManager::ORDER_CREATED, new PromoCodeEventHandler());
      Yii::app()->eventManager->attach(Events::MAKE_ORDER, new RetailCrmMakeOrderHandler());
    }

    parent::init();
  }

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }
}