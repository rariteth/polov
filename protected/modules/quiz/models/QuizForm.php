<?php

namespace argilla\modules\quiz\models;

use CMap;
use SActiveRecord;

/**
 * @method static QuizForm model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $date
 * @property string $comment
 * @property string $result
 * @property string $products
 */
class QuizForm extends SActiveRecord
{
  public $products;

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
      array('result, comment, products', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
      'result' => 'Результат опроса',
    ));
  }
  
  
  public function getMailResult()
  {
    $result = nl2br(nl2br($this->result));
  
    $result = preg_replace('#(.+)(:.+)#', '<b>$1</b>$2', $result);
    
    return $result;
  }
  
}