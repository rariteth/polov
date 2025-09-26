<?php
/**
 * @method static ContactForm model(string $class = __CLASS__)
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
class ContactForm extends Question
{

  public $categoryId;

  public function tableName()
  {
    return 'question_form';
  }

  public function rules()
  {
    return array(
      array('name, phone, question', 'required'),
      array('viewed', 'numerical', 'integerOnly' => true),
      array('name, phone, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('question, category', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'question' => 'Ваш отзыв'
    ]);
  }


}