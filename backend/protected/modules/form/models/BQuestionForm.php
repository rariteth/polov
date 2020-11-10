<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BQuestionForm model(string $class = __CLASS__)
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
class BQuestionForm extends BActiveRecord
{
  public function behaviors()
  {
    return array(
      'dateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date',
      )
    );
  }


  public function rules()
  {
    return array(
      array('name, phone, email', 'required'),
      array('viewed', 'numerical', 'integerOnly' => true),
      array('name, phone, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('question', 'safe'),
      array('id, name, phone, email, question, date, viewed, url', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'question' => 'Вопрос',
      'date' => 'Создано',
      'viewed' => 'Просмотрено',
      'url' => 'Отправлено со страницы',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('question', $this->question, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('viewed', $this->viewed);
    $criteria->compare('url', $this->url, true);

    return $criteria;
  }
}