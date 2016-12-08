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
 * @property string $free_limit
 * @property string $delivery_price
 * @property integer $always_free_delivery
 */
class BOrderDeliveryTypeItem extends BActiveRecord
{
  public function rules()
  {
    return [
      array('name, assignment_id, priority, free_limit, delivery_price, always_free_delivery', 'safe'),
    ];
  }

  public function afterSave()
  {
    parent::afterSave();

    $filterManager = new BFilterManager();
    $filterManager->doAssociationBySourceModel($this, 'BProduct');
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'assignment_id' => 'Основной раздел',
      'priority' => 'Приоритет',
      'free_limit' => 'Бесплатный порог',
      'delivery_price' => 'Цена доставки',
      'always_free_delivery' => 'Бесплатная доставка',
    ]);
  }
}