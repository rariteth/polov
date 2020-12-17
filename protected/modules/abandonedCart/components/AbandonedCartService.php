<?php

namespace argilla\modules\abandonedCart\components;

use argilla\core\traits\Singleton;
use argilla\modules\abandonedCart\models\AbandonedCart;
use argilla\modules\promoCode\components\PromoManager;
use argilla\modules\promoCode\models\PromoCode;

/**
 * Class AbandonedCartService
 * @method static self getInstance()
 */
class AbandonedCartService
{
  use Singleton;

  /**
   * @var AbandonedCart
   */
  protected $model;

  public function getModel(): AbandonedCart
  {
     if(is_null($this->model))
     {
       $this->model = AbandonedCart::model()->findByPk(1);
       $pm = new PromoManager();
       if( !($promoCodeModel = $this->getPromoCodeModel()) )
         $this->model->enabled = false;
       if($promoCodeModel && $promoCodeModel->code == $pm->getCode())
         $this->model->enabled = false;
       if($this->model->getTimeShowSeconds() == 0 )
         $this->model->enabled = false;
     }

     return $this->model;
  }

  public function getPromoCodeModel(): ?PromoCode
  {
    return PromoCode::model()->findByPk($this->getModel()->code_id);
  }
}