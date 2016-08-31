<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BOrderPaymentTypeItem
 * @property integer $id
 * @property string $name
 * @property string $order_payment_type_id
 */
class BOrderPaymentTypeItem extends BActiveRecord
{
  public function rules()
  {
    return [
      array('name', 'safe'),
    ];
  }
}