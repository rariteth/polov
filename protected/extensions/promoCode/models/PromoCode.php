<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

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
 *
 * @property PromoCodePeriod[] $periods
 * @mixin AssociationBehavior
 */
class PromoCode extends FActiveRecord
{
  private $productIdList;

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
      'periods' => array(self::HAS_MANY, 'PromoCodePeriod', 'promo_code_id'),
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
    if( $this->isAllowedDiscount($product->id) )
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
}