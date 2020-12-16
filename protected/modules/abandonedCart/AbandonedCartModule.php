<?php

namespace argilla\modules\abandonedCart;

use argilla\modules\abandonedCart\controllers\BAbandonedCartController;
use Yii, BModule;

Yii::import('backend.components.BModule');

class AbandonedCartModule extends BModule
{
  public $defaultController = BAbandonedCartController::class;

  public $name = 'Брошенная корзина';

  public $showInMenu = false;

  public $controllerNamespace = 'argilla\modules\abandonedCart\controllers';

/*  public $frontendControllerMap = [
    'promoCode' => PromoCodeController::class
  ];*/

/*  public function init()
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
  }*/
}