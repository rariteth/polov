<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class OrderPayment
 * @property integer $id
 * @property string $status
 * @property integer $order_id
 * @property integer $payment_type_id
 * @property string $system_id
 * @property integer $system_payment_type_id
 * @property integer $payment_id
 * @property integer $captured_status
 * @property Order $order
 * @property OrderPaymentType $paymentType
 * @property PlatronPaymentType $systemPaymentType
 * @mixin PlatronPaymentBehavior
 */
class OrderPayment extends FActiveRecord
{
  const STATUS_SUCCESSFUL = 'successful';

  public $childValue;

  public function behaviors()
  {
    return [
      'paymentBehavior' => 'frontend.models.order.behaviors.AssistPaymentBehavior',
    ];
  }

  public function rules()
  {
    return [
      //['payment_type_id', 'required'],
      //['childValue', 'required'],
      ['payment_type_id, system_payment_type_id', 'safe'],
      ['childValue', 'validateChildItem']
    ];
  }

  public function validateChildItem($attribute)
  {
    if( empty($this->paymentType) )
      return;

    if( empty($this->paymentType->childrenItems) )
      return;

    if( empty($this->{$attribute}) )
    {
      $this->addError('childValue', 'Выберите дочерний элемент');
      return false;
    }

    return true;
  }

  public function relations()
  {
    return [
      'paymentType' => array(self::BELONGS_TO, 'OrderPaymentType', 'payment_type_id'),
      'systemPaymentType' => array(self::BELONGS_TO, 'PlatronPaymentType', 'system_payment_type_id'),
    ];
  }

  public function isCredit()
  {
    if( !isset($this->paymentType) )
      return false;

    return in_array($this->payment_type_id, [OrderPaymentType::RUSSIAN_STANDARD, OrderPaymentType::BUY_ON_CREDIT, OrderPaymentType::DIRECT_CREDIT]);
  }

  protected function beforeSave()
  {
    /*if( $this->order_id && $this->payment_type_id == $this->getPaymentSystemTypeId() && empty($this->payment_type_id) )
        throw new CHttpException(500, 'Не задано обязательное свойство system_payment_type_id');*/

    return parent::beforeSave();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'payment_type_id' => 'Метод оплаты',
      'system_payment_type_id' => ''
    ]);
  }

  public function isPayed()
  {
    return $this->status == static::STATUS_SUCCESSFUL;
  }
}