<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BOrderDeliveryTypeItem
 * @property integer $id
 * @property string $name
 * @property string $order_delivery_type_id
 */
class BOrderDeliveryTypeItem extends BActiveRecord
{
  public function rules()
  {
    return [
      array('name, assignment_id, priority, free_limit, delivery_price', 'safe'),
    ];
  }
}