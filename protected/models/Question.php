<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static Question model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $question
 * @property string $date
 * @property integer $viewed
 * @property string $url
 */
class Question extends SActiveRecord
{

  public $categoryId;

  public function tableName()
  {
    return 'question_form';
  }

  public function rules()
  {
    return array(
      array('verifyCode', 'GCaptchaValidator'),
      array('name, phone, email', 'required'),
      array('viewed', 'numerical', 'integerOnly' => true),
      array('name, phone, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('question, category', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
      'question' => 'Вопрос',
      'date' => 'Create At',
      'viewed' => 'Viewed',
      'url' => 'Sended From Url',
      'category' => 'Нужно',
    ));
  }
}