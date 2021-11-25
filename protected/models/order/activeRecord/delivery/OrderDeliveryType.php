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
 * @property string $distance_price
 * @property bool $visible
 * @property OrderDeliveryTypeItem[] $childrenItems
 */
class OrderDeliveryType extends SActiveRecord
{
  const SELF_DELIVERY = 1;
  
  const DELIVERY_MOSCOW = 2;
  
  const DELIVERY_MOSCOW_REGION = 3;
  
  const DELIVERY_REGION = 4;
  
  const DELIVERY_FAST = 5;
  
  const DELIVERY_COURIER = 7;
  
  const DELIVERY_TO_PICK_POINT = 6;
  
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
  
  public function relations()
  {
    return [
      'childrenItems' => [self::HAS_MANY, 'OrderDeliveryTypeItem', 'order_delivery_type_id']
    ];
  }
  
  //Hint  Для отображенияв  конкретном item формы
  public function getHint()
  {
    $sumOrder = Yii::app()->controller->basket->getSumTotal(true);
  
    if( $this->minimal_price > $sumOrder )
      return 'Этот способ доставки доступен от '.PriceHelper::price($this->minimal_price, ' руб.');
    
    return $this->short_text;
  }
  
  //Options  Для отображенияв  конкретном item формы
  public function gethtmlOptions()
  {
    $sumOrder = Yii::app()->controller->basket->getSumTotal(true);
    
    if( $this->minimal_price > $sumOrder )
      return ['disabled' => 'disabled'];
    
    return [];
  }
  
  public function getLabel()
  {
    $html = '<span class="bb item--name">'.$this->name.'</span>';
    $html .= ViewHelper::replace(
      $this->short_text, [
      'price' => CHtml::tag('span', ['class' => 'js-delivery-price-'.$this->id], PriceHelper::price($this->price, ' руб.'))
    ]);
    
    if( !empty($this->notice) )
    {
      $html .= '<a href="#delivery-popup-'.$this->id.'" class="js-overlay">Подробнее</a>';
      $html .= '<div class="popup mobile-full-size-popup js-popup" id="delivery-popup-'.$this->id.'">
              <span class="popup--close js-popup-close"></span><div class="s18 bb uppercase m15 popup--caption">'.$this->name.'</div>
              <div class="text-container normal-m s14">'.$this->notice.'</div></div>';
    }
    
    return $html;
  }
  
  public function getChildForm()
  {
    $output = '';
    
    if( empty($this->childrenItems) )
      return $output;
    
    $name = get_class($this).'item[' + $this->id + ']';
    $output = CHtml::radioButtonList($name, null, CHtml::listData($this->childrenItems, 'id', 'name'));
    
    /*    $output .= '<div class="children-form" data-parent="'.$this->id.'">';
    $output .= Yii::app()->controller->widget('FormInputWidget', [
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
    $output .= '</div>';*/
    
    return $output;
  }
}