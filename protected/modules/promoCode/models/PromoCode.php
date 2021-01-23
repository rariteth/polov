<?php

namespace argilla\modules\promoCode\models;

use Arr;
use AssociationBehavior;
use BActiveRecord, Yii;
use CDbCriteria;
use Product;
use TimeHelper;

Yii::import('frontend.components.ar.FActiveRecord');
Yii::import('frontend.models.behaviors.AssociationBehavior');
Yii::import('frontend.extensions.promoCode.models.PromoCodePeriod');
Yii::import('frontend.share.helpers.TimeHelper');

/**
 * Class PromoCode
 *
 * @method static PromoCode model(string $class = __CLASS__)
 * @property integer $id
 * @property string $code
 * @property string $discount
 * @property string $max_product_discount_price
 * @property string $notice
 * @property integer $disposable
 * @property integer $used
 * @property integer $active
 * @property integer $type
 * @property integer $for_all_products
 *
 * @property PromoCodePeriod[] $periods
 * @mixin AssociationBehavior
 */
class PromoCode extends \SActiveRecord
{
  private $productIdList;

  const TYPE_NORMAL = 0;

  public function rules()
  {
    return array(
      array('used', 'numerical', 'integerOnly' => true)
    );
  }

  public function behaviors()
  {
    return array(
      'associationBehavior' => array('class' => 'AssociationBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, PromoCodePeriod::class, 'promo_code_id'),
    );
  }

  public function activePeriod()
  {
    $result = false;

    foreach($this->periods as $period)
    {
      $result = max($result, TimeHelper::inInterval(
        TimeHelper::getByString($period->date_from),
        TimeHelper::getByString($period->date_to),
        TimeHelper::now(),
        TimeHelper::CONTAINS_BOTH_BORDER
      ));
    }

    return $result;
  }

  public function getDiscount(Product $product)
  {
    // Если на продукте применина скидка из модуля скидки, то скидка по промокоду не действует
    if( isset($product->discount_id) && $product->discount_id > 0)
      return null;

    // Галочка для всех продуктов
    if( $this->for_all_products)
      return $this->discount;

    return $this->getDiscountByProductId($product->id);
  }

  public function getDiscountByProductId($productId)
  {
    if (in_array($this->type, [self::TYPE_NORMAL]) && $this->isAllowedDiscount($productId))
      return $this->discount;

    return 0;
  }

  public function apply()
  {
    $attributes = ['used' => $this->used + 1];

    if( $this->disposable )
      $attributes['active'] = 0;

    $this->updateByPk($this->primaryKey, $attributes);
  }

  public function getActualList()
  {
    $criteria = new CDbCriteria();
    $criteria->with = ['periods'];
    $criteria->order = 'code';
    $criteria->compare('active', 1);

    return array_filter($this->findAll($criteria), function (PromoCode $item) {
      return $item->activePeriod();
    });
  }

  protected function isAllowedDiscount($productId)
  {
    $productIdList = $this->getAssociationProductIdList();

    return isset($productIdList[$productId]);
  }

  protected function getAssociationProductIdList()
  {
    if( is_null($this->productIdList) )
    {
      $this->productIdList = Arr::createWithSameKeys($this->getAssociationForMe('product')->getKeys());
    }

    return $this->productIdList;
  }

  public function getType()
  {
    if ($this->hasAttribute('type'))
      $type = $this->getAttribute('type');
    else
      $type = self::TYPE_NORMAL;

    return in_array($type, [self::TYPE_NORMAL]) ? $type : self::TYPE_NORMAL;
  }
}