<?php

namespace argilla\modules\discount\controllers;

use argilla\modules\discount\models\BDiscount;
use argilla\modules\discount\models\BDiscountPeriod;

class BDiscountController extends \BController implements \BackendMenuInterface
{
  public $position = 30;

  public $name = 'Скидки';

  public $modelClass = BDiscount::class;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'banner', [
      'id' => 'discount',
      'label' => $this->name,
      'url' => '/backend/discount/discount',
      'active' => false,
      'position' => 400,
      'icon' => ' fa-credit-card'
    ]);
  }

  protected function getModelsAllowedForSave()
  {
    return array('periods' => BDiscountPeriod::class);
  }
}