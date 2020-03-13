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
 * @property string $sex
 */
class UserProfile extends SActiveRecord
{
  public function rules()
  {
    return array(
      array('name', 'required', 'except' => User::SCENARIO_REGISTRATION),
      array('name, last_name, patronymic, address, birthday, phone', 'safe'),
      array('not_send_notification', 'safe'),
      array('sex', 'safe'),
      array('not_send_notification', 'generateHash')
    );
  }

  public function behaviors()
  {
    return array(
      'dateFormatBehavior' => array(
        'class' => 'DateFormatBehavior',
        'attribute' => 'birthday',
      )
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
      'bicycle' => 'Модель велосипеда',
      'birthday' => 'Дата рождения',
      'discount' => 'Персональная скидка',
      'not_send_notification' => 'Не присылать уведомления',
      'sex' => 'Пол'
    ));
  }
}