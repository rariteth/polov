<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order
 */

/**
 * Class OrderDeliveryType
 * @method static OrderDeliveryType model(string $className = __CLASS__)
 * @property int $id
 * @property string $name
 * @property int $position
 * @property string $short_text
 * @property string $notice
 * @property string $minimal_price
 * @property string $price
 * @property string $free_delivery_price_limit
 * @property bool $always_free_delivery
 * @property bool $visible
 * @property OrderDeliveryTypeItem[] $childrenItems
 */
class OrderDeliveryType extends FActiveRecord
{
  const SELF_DELIVERY = 1;

  const DELIVERY_MOSCOW = 2;

  const DELIVERY_MOSCOW_REGION = 3;

  const DELIVERY_REGION = 4;

  const DELIVERY_FAST = 5;

  public $order_delivery_type_id;

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return [
      'condition' => $alias.'.visible = :visible',
      'order' => $alias.'.position',
      'params' => [
        ':visible' => '1',
      ],
    ];
  }

  public function regionScope()
  {
    if( isset(Yii::app()->location) && Yii::app()->location->isMoscow() )
    {
      $this->getDbCriteria()->addNotInCondition('id', [self::DELIVERY_REGION]);
    }
    else
    {
      $this->getDbCriteria()->addInCondition('id', [self::DELIVERY_REGION]);
    }

    return $this;
  }

  public function relations()
  {
    return [
      'childrenItems' => [self::HAS_MANY, 'OrderDeliveryTypeItem', 'order_delivery_type_id']
    ];
  }

  public function calcDelivery($orderSum)
  {
    if( is_null($this->id) )
      return 0;

    if( !$this->isFreeDelivery($orderSum) )
      return floatval($this->price);

    return 0;
  }

  public function isFreeDelivery($orderSum)
  {
    if( $this->always_free_delivery )
      return true;

    if( PriceHelper::isEmpty($this->free_delivery_price_limit) )
      return false;

    if( floatval($this->free_delivery_price_limit) <= $orderSum )
      return true;

    return false;
  }

  public function getLabel()
  {
    $html = '<span class="bb item--name">'.$this->name.'</span>';
    $html .= ViewHelper::replace($this->short_text, array('price' => PriceHelper::price($this->price, ' руб.')));

    if( !empty($this->notice) )
    {
      $html .= '<a href="#delivery-popup-'.$this->id.'" class="js-overlay">Подробнее</a>';
      $html .= '<div class="popup mobile-full-size-popup js-popup" id="delivery-popup-'.$this->id.'">
              <span class="popup--close js-popup-close"></span><div class="s18 bb uppercase m15 popup--caption">'.$this->name.'</div>
              <div class="text-container normal-m s14">'.$this->notice.'</div></div>';
    }

    return $html;
  }

  public function getChildrenForm()
  {
    if( empty($this->childrenItems) )
      return '';

    return Yii::app()->controller->widget('FormInputWidget', [
      'attribute' => 'order_delivery_type_id',
      'model' => $this,
      'coreType' => 'radiolist',
      'options' => [
        'template' => '<div class="radio-field">{input}{label}</div>',
        'attributeValue' => 'id',
        'attributeLabel' => 'name'
      ],
      'elementItems' => $this->childrenItems,
    ], true);
    //$html .= CHtml::radioButtonList('OrderDelivery[delivery_type_item_id][]', '', array('test' => 'test'));
  }

  /**
   * @return string
   */
  public static function getJsonDeliveryData()
  {
    $orderPrice = Yii::app()->controller->basket->getSum();

    return CJSON::encode(CHtml::listData(self::model()->findAll(), 'id', function (OrderDeliveryType $deliveryType) use ($orderPrice)
    {
      return array(
        'price' => floatval($deliveryType->price),
        'minimalPrice' => floatval($deliveryType->minimal_price),
        'freeDeliveryPrice' => $deliveryType->isFreeDelivery($orderPrice) ? 'free' : floatval($deliveryType->free_delivery_price_limit),
      );
    }));
  }

  public static function getAddressAvailableList()
  {
    return [
      self::DELIVERY_MOSCOW,
      self::DELIVERY_MOSCOW_REGION,
      self::DELIVERY_REGION,
      self::DELIVERY_FAST
    ];
  }
}