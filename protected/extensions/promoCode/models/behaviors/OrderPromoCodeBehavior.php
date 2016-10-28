<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * public function behaviors()
 * {
 *   return array(
 *     'promoCode' => 'frontend.extensions.promoCode.models.behaviors.OrderPromoCodeBehavior'
 *   );
 * }
 */
Yii::import('frontend.extensions.promoCode.DaoOrderPromoCode');
/**
 * Class OrderPromoCodeBehavior
 * @property Order $owner
 */
class OrderPromoCodeBehavior extends SActiveRecordBehavior
{
  const ORDER_PROMO_CODE_TABLE = '{{order_promo_code}}';

  /**
   * @var DaoOrderPromoCode
   */
  protected $daoOrderPromoCode;

  public function init()
  {
    $this->daoOrderPromoCode = new DaoOrderPromoCode();
  }

  public function afterSave($event)
  {
    parent::afterSave($event);

    $code = Yii::app()->promo->getCode();

    Yii::app()->promo->applyCode();
    if( !empty($code))
    {
      $this->daoOrderPromoCode->insertOrderPromoCode(['order_id' => $this->owner->id, 'promo_code' => $code]);
    }
  }
}