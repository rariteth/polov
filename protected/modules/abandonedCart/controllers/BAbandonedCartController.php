<?php

namespace argilla\modules\abandonedCart\controllers;

use argilla\modules\abandonedCart\models\BAbandonedCart;

class BAbandonedCartController extends \BController implements \BackendMenuInterface
{
  public $position = 30;

  public $name = 'Брошенная корзина';

  public $modelClass = BAbandonedCart::class;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'banner', [
      'id' => 'abandonedCart',
      'label' => $this->name,
      'url' => '/backend/abandonedCart/abandonedCart',
      'active' => false,
      'position' => 400,
      'icon' => ' fa-cart-arrow-down'
    ]);
  }

  public function actionIndex()
  {
    $this->actionUpdate(1);
  }

}