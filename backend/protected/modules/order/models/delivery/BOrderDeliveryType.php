<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BOrderDeliveryType model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property integer $position
 * @property string $notice
 * @property string $minimal_price
 * @property string $price
 * @property string $free_delivery_price_limit
 * @property bool $always_free_delivery
 * @property string $distance_price
 * @property integer $visible
 *
 * @property BOrder[] $orders
 * @property BOrderDeliveryTypeItem[] $items
 */
class BOrderDeliveryType extends BActiveRecord
{
  public function behaviors()
  {
    return array_merge([
      'jsonFieldBehavior' => ['class' => \argilla\core\json\JsonFieldBehavior::class, 'field' => 'price_dependent_sum_data']
    ], parent::behaviors());
  }

  public function rules()
  {
    return array(
      array('name, price', 'required'),
      array('position, visible, always_free_delivery, min_delivery_period, max_delivery_period', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 128),
      array('price, free_delivery_price_limit, minimal_price, distance_price', 'length', 'max' => 10),
      array('notice, short_text', 'safe'),
      array('price_dependent_sum', 'safe'),

      array('retailcrm_code', 'length', 'max' => 255),
      array('id, name, position, price, visible', 'safe', 'on' => 'search'),

    );
  }

  public function relations()
  {
    return array(
      'orders' => array(self::HAS_MANY, 'BOrder', 'delivery_id'),
      'items' => array(self::HAS_MANY, 'BOrderDeliveryTypeItem', 'order_delivery_type_id'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'notice' => 'Описание',
      'short_text' => 'Примечание',
      'items' => 'Зависимые поля',
      'free_delivery_price_limit' => 'Лимит беспл. доставки',
      'distance_price' => 'Стоимость достваки за МКАД<br/>(за 1 км)',
      'min_delivery_period' => 'Срок доставки от (дней)',
      'max_delivery_period' => 'Срок доставки до (дней)',
      'price_dependent_sum' => 'В зависмости от суммы заказа'
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('position', $this->position);
    $criteria->compare('price', $this->price, true);
    $criteria->compare('notice', $this->notice, true);
    $criteria->compare('visible', $this->visible);

    if (!empty($this->retailcrm_code))
      $criteria->compare('retailcrm_code', $this->retailcrm_code);

    return $criteria;
  }
}