<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order
 */
/**
 * Class Order
 * @method static Order model(string $className = __CLASS__)
 * @property integer $id
 * @property integer $market_id
 * @property integer $user_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $address
 * @property string $comment
 * @property string $type
 * @property float $sum
 * @property integer $ip
 * @property string $date_create
 * @property integer $status_id
 * @property string $status_export
 * @property string $order_comment
 * @property bool $deleted
 * @property argilla\collection\FBasket $basket
 * @property string $totalSum
 * @property string $deliveryPrice
 * @property OrderPayment $payment
 * @property OrderDelivery $delivery
 * @property OrderProduct[] $products
 * @property OrderStatus $status
 * @mixin PlatronPaymentBehavior
 */
class Order extends SActiveRecord
{
  const TYPE_FAST = 'fast';

  const TYPE_BASKET = 'basket';

  public $agreementConfirmed;

  protected $fastOrderBasket;

  public function rules()
  {
    return array(
      array('phone, name', 'required', 'except' => 'fastOrder, market'),
      array('phone', 'required', 'on' => 'fastOrder'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('phone', 'length', 'min' => 18, 'max' => 18,
        'message' => 'Пожалуйста, введите правильный телефонный номер',
        'tooShort' => 'Пожалуйста, введите правильный телефонный номер',
        'tooLong' => 'Пожалуйста, введите правильный телефонный номер'
      ),
      array('email', 'filter', 'filter' => function ($value) {
        return trim($value);
      }),
      array('email', 'email'),
      array('name, phone, address, comment', 'length', 'min' => 3, 'max' => 255),
      array('sum, external_id', 'safe'),
      //['name', 'requiredName'],
      //array('agreementConfirmed', 'required', 'requiredValue' => 1, 'except' => 'fastOrder, market', 'message' => 'Необходимо дать согласие на обработку своих персональных данных.'),
      //array('agreementConfirmed', 'numerical', 'integerOnly' => true),

      array('status_export', 'safe', 'on' => 'market'),
    );
  }

  public function attributeLabels()
  {
    return array(
      'name' => $this->isFast() ? 'Имя получателя' : 'ФИО',
      'email' => 'E-mail',
      'phone' => 'Телефон для связи',
      'comment' => 'Комментарии к заказу'
    );
  }

  /**
   * @return array
   */
  public function relations()
  {
    return array(
      'products' => [self::HAS_MANY, 'OrderProduct', 'order_id'],
      'status' => [self::BELONGS_TO, 'OrderStatus', 'status_id'],
      'delivery' => [self::HAS_ONE, 'OrderDelivery', 'order_id'],
      'payment' => [self::HAS_ONE, 'OrderPayment', 'order_id'],
    );
  }

/*  public function requiredName()
  {
    if( Yii::app()->request->getParam('OrderPayment', ['payment_type_id' => null])['payment_type_id'] == \argilla\order\entity\Payment::TYPE_CARD && empty($this->name) )
    {
      $this->addError('name', 'Необходимо заполнить поле «ФИО».');
    }
  }*/

  protected function isFast()
  {
    return $this->scenario == 'fastOrder';
  }

  protected function getBasket()
  {
    if( $this->isFast() )
      return $this->fastOrderBasket;

    return Yii::app()->controller->basket;
  }
}