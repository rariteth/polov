<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.user
 *
 * @method static UserProfile model(string $class = __CLASS__)
 *
 * @property integer $user_id
 * @property string $name
 * @property string $last_name
 * @property string $patronymic
 * @property string $address
 * @property string $phone
 * @property string $birthday
 * @property string $discount
 * @property string $score
 * @property integer $not_send_notification
 * @property string $unsubscribe_notification_hash
 *
 * @property integer $payment_notification_type
 * @property integer $delivery_notification_type
 *
 * @property string $position
 * @property string $img
 * @property FSingleImage $image
 */
class UserProfile extends FActiveRecord
{
  public function rules()
  {
    return array(
      array('name', 'required', 'except' => User::SCENARIO_REGISTRATION),
      array('name, last_name, patronymic, address, birthday, phone', 'safe'),
      array('not_send_notification', 'safe'),
      //array('not_send_notification', 'generateHash')
      array('payment_notification_type, delivery_notification_type', 'numerical', 'integerOnly' => true),

    );
  }

  public function behaviors()
  {
    return array(
      'dateFormatBehavior' => array(
        'class' => 'DateFormatBehavior',
        'attribute' => 'birthday',
      ),
      'imageBehavior' => array(
          'class' => 'SingleImageBehavior',
          'path' => 'user',
          'useDefaultImage' => false,
          'defaultImage' => '',
      ),
    );
  }

  public function generateHash()
  {
    if( !$this->not_send_notification && empty($this->unsubscribe_notification_hash) )
    {
      $currentTime = (new DateTime())->getTimestamp();
      $this->unsubscribe_notification_hash = md5($this->user_id.$currentTime.'saltOne').md5(($currentTime + 3).'saltTwo');
    }
    else if( $this->not_send_notification )
      $this->unsubscribe_notification_hash = '';
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'last_name' => 'Фамилия',
      'patronymic' => 'Отчество',
      'phone' => 'Контактный телефон',
      'address' => 'Адрес',
      'position' => 'Должность',
      'bicycle' => 'Модель велосипеда',
      'birthday' => 'Дата рождения',
      'discount' => 'Персональная скидка',
      'not_send_notification' => 'Не присылать уведомления'
    ));
  }

  public function getPaymentNotificationName()
  {
    return static::getPaymentNotificationTypeLabels()[$this->payment_notification_type];
  }

  public static function getPaymentNotificationTypeLabels()
  {
    return [
      1 => 'по email и sms',
      2 => 'по email',
      3 => 'по sms',
      0 => 'отказаться от всех видов уведомлений',
    ];
  }

  public function getDeliveryNotificationName()
  {
    return static::getDeliveryNotificationTypeLabels()[$this->delivery_notification_type];
  }

  public static function getDeliveryNotificationTypeLabels()
  {
    return [
      1 => 'по email и sms',
      2 => 'по email',
      3 => 'по sms',
      0 => 'отказаться от всех видов уведомлений',
    ];

    return [
      0 => 'по email',
      1 => 'по телефону',
    ];
  }


}