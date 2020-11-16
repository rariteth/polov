<?php

namespace argilla\modules\promoCode\components;

use argilla\modules\promoCode\components\widget\PromoMessages;
use argilla\modules\promoCode\models\PromoCode;
use CApplicationComponent;
use Product;
use ProductOffer;
use Yii;

Yii::import('frontend.extensions.promoCode.models.*');
Yii::import('frontend.extensions.promoCode.PromoMessages');
/**
 * Class PromoManager
 */
class PromoManager extends CApplicationComponent
{
  const FIRST_ORDER_CODE_ID = 109;

  public $sessionKey = 'promoCode';

  protected $firstOrderCode = 'first';

  /**
   * @var PromoCode
   */
  protected $promoCode;

  public function init()
  {
    parent::init();

    if( $firstOrderCode = PromoCode::model()->findByPk(self::FIRST_ORDER_CODE_ID) )
      $this->firstOrderCode = $firstOrderCode->code;

    $this->loadPromoCode();
  }

  public function checkCodeAndGetMessage($promoCode)
  {
    $this->clearCode();

    if( !$promoCode )
      return PromoMessages::ERROR_EMPTY_CODE;

    if( !($promo = $this->findPromoCode($promoCode)) )
    {
      return PromoMessages::ERROR_WRONG_CODE;
    }

    if( !$promo->activePeriod() )
      return PromoMessages::ERROR_END_TIME;

    if( $promo->disposable && $promo->used > 0 )
      return PromoMessages::ERROR_USED;

    if( !$promo->active )
      return PromoMessages::ERROR_DISABLED_CODE;

/*    if( $this->onlySpecialPrices() )
      return PromoMessages::ERROR_BASKET_NOT_HAS_PROMO_PRODUCTS;*/

    if( $promoCode == $this->firstOrderCode )
    {
      if( Yii::app()->getUser()->isGuest )
        return PromoMessages::ERROR_USED;
    }

    $this->setPromoCode($promo);

    return PromoMessages::SUCCESS;
  }

  public function onlySpecialPrices()
  {
    $collection = Yii::app()->controller->basket->getCollection()->getIterator();
    $specialPrices = [];
    foreach($collection as $item)
      $specialPrices[] = ($item instanceof ProductOffer ? $item->product->special_price : $item->special_price);

    $onlySpecialPrices = array_reduce($specialPrices, function ($result, $item) {
      return $result && (bool)$item;
    }, true);

    return $onlySpecialPrices;
  }

  public function getCode()
  {
    $data = Yii::app()->session->get($this->sessionKey);
    $code = $data ? $data['code'] : '';

    if( empty($code) )
    {

      if( Yii::app()->request->getPost('action') != 'clear' )
      {
        if( !Yii::app()->session[$this->sessionKey."_clear_state"] )
        {
          if( $codeFirstOrder = $this->getCodeForFirstOrder() )
            $code = $codeFirstOrder;
        }

        Yii::app()->session[$this->sessionKey."_clear_state"] = 0;
      }
      else
      {
        Yii::app()->session[$this->sessionKey."_clear_state"] = 1;
      }
    }

    return $code;
  }

  public function getDiscount(Product $product)
  {
    if( empty($this->promoCode) )
      return 0;

    return $this->promoCode->getDiscount($product);
  }


  public function applyCode()
  {
    if( isset($this->promoCode) )
    {
      $this->promoCode->apply();
    }

    $this->clearCode();
  }

  public function clearCode()
  {
    Yii::app()->session->remove($this->sessionKey);
  }

  public function getPromoCodeType()
  {
    if ($this->promoCode)
      return $this->promoCode->type;

    return null;
  }

  public function isPromoCodeNormal()
  {
    return PromoCode::TYPE_NORMAL == $this->getPromoCodeType();
  }

  protected function setPromoCode($model)
  {
    $data = array(
      'code' => $model->code,
      'discount' => $model->discount,
      'type' => isset($model->type_code) ? $model->type_code : ''
    );

    Yii::app()->session->add($this->sessionKey, $data);
  }

  private function loadPromoCode()
  {
    if( $code = $this->getCode() )
    {
      $this->promoCode = $this->findPromoCode($code);
    }
  }

  /**
   * @param $code
   *
   * @return PromoCode
   */
  private function findPromoCode($code)
  {
    if( strpos(strtoupper($code), 'WP') === 0 && strlen($code) === 12 )
    {
      $model = PromoCode::model()->findByAttributes(['code' => 'WP0000000000']);
      $model->code = $code;

      return $model;
    }

    return PromoCode::model()->findByAttributes(array('code' => $code));
  }

  private function getCodeForFirstOrder()
  {
    if( Yii::app()->getUser()->isGuest )
      return null;

    if( Yii::app()->user->data->status_vip != 0 )
      return null;

    return $this->firstOrderCode;
  }
}