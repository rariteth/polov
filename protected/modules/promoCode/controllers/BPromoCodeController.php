<?php

namespace argilla\modules\promoCode\controllers;

use argilla\modules\promoCode\models\BPromoCode;
use argilla\modules\promoCode\models\BPromoCodePeriod;
use BController;

class BPromoCodeController extends BController implements \BackendMenuInterface
{
  public $position = 30;

  public $name = 'Промо коды';

  public $modelClass = BPromoCode::class;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'banner', [
      'id' => 'promoCode',
      'label' => 'Промо коды',
      'url' => '/backend/promoCode/promoCode',
      'active' => false,
      'position' => 300,
      'icon' => ' fa-users'
    ]);
  }

  protected function getModelsAllowedForSave()
  {
    return array('periods' => BPromoCodePeriod::class);
  }
}