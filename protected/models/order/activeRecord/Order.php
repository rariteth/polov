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
 * @property string $external_id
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
 *
 * @property string $main_manager_guid
 * @property string[] $main_manager
 * @property string $second_manager_guid
 * @property string[] $second_manager
 *
 * @mixin PlatronPaymentBehavior
 */
class Order extends FActiveRecord
{
  const TYPE_FAST = 'fast';

  const TYPE_FAVORITES = 'favorites';

  const TYPE_BASKET = 'basket';

  public $agreementConfirmed;

  protected $fastOrderBasket;

  protected $customFieldsDecoded;

  public function rules()
  {
    return array(
      array('phone', 'required', 'except' => 'fastOrder, market, favoritesOrder'),
      array('phone', 'required', 'on' => 'fastOrder, favoritesOrder'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('email', 'email'),
      array('name, phone, address, comment', 'length', 'min' => 3, 'max' => 255),
      array('sum, external_id', 'safe'),

      //array('agreementConfirmed', 'required', 'requiredValue' => 1, 'except' => 'fastOrder, market', 'message' => 'Необходимо принять пользовательское соглашение'),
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

/*  public function getTotalSum()
  {
    return $this->delivery ? $this->delivery->delivery_price + $this->sum : $this->sum;
  }

  public function getDeliveryPrice()
  {
    return !empty($this->delivery->delivery_price) ? $this->delivery->delivery_price : null;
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

  public function getCustomField($field)
  {
      if (!is_array($this->customFieldsDecoded))
      {
          $this->customFieldsDecoded = empty($this->custom_fields) ? [] : json_decode($this->custom_fields);
      }

      if (isset($this->customFieldsDecoded[$field]))
          return $this->customFieldsDecoded[$field];

      if ('main_manager' == $field)
        return ['name' => '', 'phone' => ''];

      if ('second_manager' == $field)
        return ['name' => '', 'phone' => ''];

      return null;
  }

  public function __get($name)
  {
      try
      {
          return parent::__get($name);
      }
      catch (\Exception $e)
      {
          $ret = $this->getCustomField($name);
          if (null !== $ret)
              return $ret;

          throw $e;
      }
  }
}