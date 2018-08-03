<?php
/**
 * @author Vladimir Utenkov <utenkov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order
 *
 * Class OrderProduct
 *
 * @property int    $id
 * @property int    $order_id
 * @property string $name
 * @property float  $price
 * @property float  $priceWithDiscount
 * @property float  $priceWithoutDiscount
 * @property int    $count
 * @property float  $discount
 * @property float  $discountPercent
 * @property float  $sum
 * @property float  $sumWithDiscount
 * @property float  $sumWithoutDiscount
 * @property int    $groupId
 * @property string $comment
 *
 * @property OrderProductHistory $history
 * @property OrderProductItem[] $items
 */
class OrderProduct extends FActiveRecord
{
  public function rules()
  {
    return [
      ['order_id', 'required'],
      ['name, price, count, sum, discount', 'safe'],
    ];
  }

  public function relations()
  {
    return [
      'history' => [self::HAS_ONE, 'OrderProductHistory', 'order_product_id'],
      'items' => [self::HAS_MANY, 'OrderProductItem', 'order_product_id', 'order' => 'type, name, value'],
    ];
  }

  public function afterFind()
  {
    $this->discount = floatval($this->discount);
  }

  /**
   * @param $type
   * @param array $typeExceptions
   *
   * @return OrderProductItem[]|array
   */
  public function getItems($type = null, array $typeExceptions = array())
  {
    $items = array();

    foreach($this->items as $item)
    {
      if( !is_null($type) && $item->type != $type )
        continue;

      if( in_array($item->type, $typeExceptions) )
        continue;

      $items[] = $item;
    }

    return $items;
  }

  /**
   * @param $type
   * @param $pk
   *
   * @return OrderProductItem|null
   */
  public function getItem($type, $pk = null)
  {
    foreach($this->items as $item)
    {
      if( $item->type == $type && (is_null($pk) ? 1 : $item->primaryKey == $pk) )
      {
        return $item;
      }
    }
    return null;
  }

  public function getPriceWithoutDiscount()
  {
    return $this->price + $this->discount;
  }

  public function getPriceWithDiscount()
  {
    return $this->price;
  }

  public function getSumWithDiscount()
  {
    return $this->sum;
  }

  public function getSumWithoutDiscount()
  {
    return $this->priceWithoutDiscount * $this->count;
  }

  public function getDiscountPercent()
  {
    if ($this->discount > 0 && $this->priceWithoutDiscount > 0)
      return PriceHelper::findPercent($this->discount, $this->priceWithoutDiscount);

    return 0;
  }

  public function getGroupId()
  {
    return 0;
  }

  public function getComment()
  {
    foreach ($this->items as $item)
    {
      if ('комментарий' == mb_strtolower($item->name))
        return $item->value;
    }

    return '';
  }

}