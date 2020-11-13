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
 * @property string $distance
 *
 * @property OrderDeliveryType $deliveryType
 * @property Order $order
 */
class OrderDelivery extends SActiveRecord
{
  public $delivery_type_item_id;

  public $pickpoint_id;

  public function rules()
  {
    return array(
      array('delivery_type_id', 'required'),
      array('delivery_type_id', 'default', 'value' => null),
      array('delivery_type_id', 'filter', 'filter' => function($val){if(empty($val)) return null; return $val;}),

      array('address', 'ExRequiredValidator', 'dependedAttribute' => 'delivery_type_id',
        'dependedValue' => array(
          OrderDeliveryType::DELIVERY_MOSCOW,
          OrderDeliveryType::DELIVERY_MOSCOW_REGION,
          OrderDeliveryType::DELIVERY_REGION
        )),
      ['address', 'addressValidate'],

      array('pickpoint_id', 'ExRequiredValidator', 'dependedAttribute' => 'delivery_type_id', 'dependedValue' => OrderDeliveryType::SELF_DELIVERY,  'message' => 'Необходимо выбрать «Пункт самовывоза».'),

      array('delivery_type_id, address, delivery_price, distance, pickpoint_id', 'safe')
    );
  }

  public function relations()
  {
    return array(
      'deliveryType' => array(self::BELONGS_TO, 'OrderDeliveryType', 'delivery_type_id'),
      'order' => array(self::BELONGS_TO, 'Order', 'order_id'),
    );
  }

  public function attributeLabels()
  {
    return array(
      'delivery_type_id' => 'Способ доставки',
      'address' => 'Адрес доставки',
      'distance' => 'за МКАД (км)',
      'pickpoint_id' => 'Пункт самовывоза'
    );
  }

  public function addressValidate()
  {
    if( in_array($this->delivery_type_id, [OrderDeliveryType::DELIVERY_MOSCOW, OrderDeliveryType::DELIVERY_MOSCOW_REGION]))
    {
      if(in_array(trim($this->address), ['Московская область,', 'Москва,']))
        $this->addError('address', 'Необходимо заполнить поле «'.$this->getAttributeLabel('address').'».');

    }

  }
}