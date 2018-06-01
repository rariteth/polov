<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.filter.components.BFilterManager');
/**
 * Class BOrderDeliveryTypeItem
 * @property integer $id
 * @property string $name
 * @property string $order_delivery_type_id
 * @property integer $assignment_id
 * @property integer $priority
 * @property string $distance_price
 * @property string $free_limit
 * @property string $delivery_price
 * @property integer $always_free_delivery
 */
class BOrderDeliveryTypeItem extends BActiveRecord
{
  public function behaviors()
  {
    return [
      'FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'
    ];
  }

  public function rules()
  {
    return [
      array('name, assignment_id, priority, free_limit, delivery_price, always_free_delivery, min_delivery_period, max_delivery_period, distance_price', 'safe'),
    ];
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'assignment_id' => 'Основной раздел',
      'priority' => 'Приоритет',
      'free_limit' => 'Бесплатный порог',
      'delivery_price' => 'Цена доставки',
      'distance_price' => 'Стоимость достваки за МКАД<br/>(за 1 км)',
      'always_free_delivery' => 'Бесплатная доставка',
      'min_delivery_period' => 'Срок доставки от (дней)',
      'max_delivery_period' => 'Срок доставки до (дней)',
    ]);
  }
}