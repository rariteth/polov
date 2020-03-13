<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static Partner model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $date
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $comment
 * @property string $url
 * @property string $comment_inner
 */
class Partner extends SActiveRecord
{
  public function tableName()
  {
    return 'partner_form';
  }

  public function rules()
  {
    return array(
      array('phone', 'required'),
      array('name, phone, email', 'length', 'max' => 255),
      array('email', 'emailTrim'),
      array('url, comment', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'date' => 'Дата',
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
      'comment' => 'Комментарий',
      'url' => 'Url',
    ));
  }
}