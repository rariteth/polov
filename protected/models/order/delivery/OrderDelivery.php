<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BOrderDelivery model(string $class = __CLASS__)
 *
 * @property string $order_id
 * @property string $delivery_type_id
 * @property string $delivery_price
 * @property string $address
 *
 * @property OrderDeliveryType $deliveryType
 * @property Order $order
 */
class OrderDelivery extends FActiveRecord
{
  public $delivery_type_item_id;

  public function rules()
  {
    return array(
      //array('delivery_type_id', 'required'),
      array('delivery_type_id', 'default', 'value' => null),
      array('delivery_type_id', 'filter', 'filter' => function($val){ if(empty($val)) return null; return $val;}),

      array('address', 'ExRequiredValidator', 'dependedAttribute' => 'delivery_type_id', 'dependedValue' => array(OrderDeliveryType::DELIVERY_MOSCOW, OrderDeliveryType::DELIVERY_MOSCOW_REGION, OrderDeliveryType::DELIVERY_REGION)),
      array('delivery_type_id, address, delivery_price', 'safe')
    );
  }

  public function relations()
  {
    return array(
      'deliveryType' => array(self::BELONGS_TO, 'OrderDeliveryType', 'delivery_type_id'),
      'order' => array(self::BELONGS_TO, 'Order', 'order_id'),
    );
  }

  public function beforeSave()
  {
    if( !parent::beforeSave() )
      return false;

    if( isset($this->deliveryType) )
      $this->delivery_price = $this->deliveryType->calcDelivery($this->order->sum);

    return true;
  }

  public function attributeLabels()
  {
    return array(
      'delivery_type_id' => 'Способ доставки',
      'address' => 'Адрес',
    );
  }
}