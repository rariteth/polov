<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.user.models

 * @method static BUserProfile model(string $class = __CLASS__)

 * @property integer $user_id
 * @property string $name
 * @property string $last_name
 * @property string $patronymic
 * @property string $coordinates
 * @property string $address
 * @property string $phone
 * @property string $birthday
 * @property string $discount
 *
 * @property string $not_send_notification
 *
 * @property string $position
 * @property string $img
 */
class BUserProfile extends BActiveRecord
{
  /**
   * @return string
   */
  public function tableName()
  {
    return '{{user_profile}}';
  }

  /**
   * @return array
   */
  public function rules()
  {
    return array(
      array('name', 'required'),
      array('last_name, patronymic, address, phone, birthday, coordinates, discount, position', 'safe'),
      array('not_send_notification', 'safe'),
      array('not_send_notification', 'generateHash')
    );
  }

  public function behaviors()
  {
    return array(
      'dateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'birthday',
      ),
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'),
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

  /**
   * @return array
   */
  public function attributeLabels()
  {
    return array(
      'name'         => 'Имя',
      'last_name'    => 'Фамилия',
      'patronymic'   => 'Отчество',
      'phone'        => 'Контактный телефон',
      'address'      => 'Адрес',
      'position'     => 'Должность',
      'birthday'     => 'Дата рождения',
      'coordinates'  => 'Координаты',
      'discount' => 'Персональная скидка (%)',
      'not_send_notification' => 'Запретить отправку уведомлений',
      'img' => 'Изображение',
    );
  }

  /**
   * @return string
   */
  public function getFullAddress()
  {
    return $this->address;
  }

  public function getId()
  {
      // Для нормальной работы UploadBehavior
      return $this->user_id;
  }
}