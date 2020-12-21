<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static Quiz model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $date
 * @property string $comment
 * @property string $result
 */
class Quiz extends SActiveRecord
{
  public $condition;

  public function tableName()
  {
    return 'quiz_form';
  }

  public function rules()
  {
    return array(
      array('name, phone, email', 'required'),
      array('name, phone, email', 'length', 'max' => 255),
      array('email', 'email'),
      array('result, comment', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
    ));
  }
}