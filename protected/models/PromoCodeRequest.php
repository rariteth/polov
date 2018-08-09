<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $content
 */
class PromoCodeRequest extends FActiveRecord
{
  public function rules()
  {
    return array(
      array('phone, email, name', 'required'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('name, email', 'length', 'max' => 255),
      array('content', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return array(
      'name'    => 'Имя',
      'phone'   => 'Телефон',
      'email'    => 'E-mail',
      'content' => 'Комментарий'
    );
  }
}