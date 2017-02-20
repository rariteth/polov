<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.promoCode.models.*');
Yii::import('frontend.extensions.promoCode.PromoMessages');
/**
 * Class PromoManager
 */
class PromoManager extends CApplicationComponent
{
  public $sessionKey = 'promoCode';

  /**
   * @var PromoCode
   */
  protected $promoCode;

  public function init()
  {
    parent::init();

    $this->loadPromoCode();
  }

  public function checkCodeAndGetMessage($promoCode)
  {
    $this->clearCode();

    if( !$promoCode )
      return PromoMessages::ERROR_EMPTY_CODE;

    if( !($promo = PromoCode::model()->findByAttributes(array('code' => $promoCode))) )
    {
      return PromoMessages::ERROR_WRONG_CODE;
    }

    if( !$promo->activePeriod() )
      return PromoMessages::ERROR_END_TIME;

    if( $promo->disposable && $promo->used > 0 )
      return PromoMessages::ERROR_USED;

    if( !$promo->active )
      return PromoMessages::ERROR_DISABLED_CODE;

    if($this->onlySpecialPrices())
      return PromoMessages::ERROR_BASKET_NOT_HAS_PROMO_PRODUCTS;

    $this->setPromoCode($promo);

    return PromoMessages::SUCCESS;
  }

  public function onlySpecialPrices()
  {
    $collection = Yii::app()->controller->basket->getCollection()->getIterator();
    $specialPrices = [];
    foreach($collection as $item)
      $specialPrices[] = ($item instanceof ProductOffer ? $item->product->special_price : $item->special_price);

    $onlySpecialPrices = array_reduce($specialPrices, function($result, $item) {
      return $result && (bool) $item;
    }, true);

    return $onlySpecialPrices;
  }

  public function getCode()
  {
    $data = Yii::app()->session->get($this->sessionKey);

    return ($data ? $data['code'] : '');
  }

  public function getDiscount(Product $product)
  {
    if( empty($this->promoCode) )
      return 0;

    return $this->promoCode->getDiscount($product);
  }

  /**
   * @return int|null
   */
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

  protected function setPromoCode($model)
  {
    $data = array(
      'code' =>  $model->code,
      'discount' => $model->discount,
      'type' => isset($model->type_code) ? $model->type_code : ''
    );

    Yii::app()->session->add($this->sessionKey, $data);
  }

  private function loadPromoCode()
  {
    if( $code = Yii::app()->session->get($this->sessionKey) )
    {
      $this->promoCode = PromoCode::model()->findByAttributes(array('code' => $code));
    }
  }
}