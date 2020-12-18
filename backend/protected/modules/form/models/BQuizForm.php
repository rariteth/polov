<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BQuizForm model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $date
 * @property string $comment
 * @property string $result
 */
class BQuizForm extends BActiveRecord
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
      array('name', 'required'),
      array('name, phone, email', 'length', 'max' => 255),
      array('email', 'email'),
      array('date, comment', 'safe'),
      array('id, name, phone, email, date, comment, result', 'safe', 'on' => 'search'),
    );
  }

  public function defaultScope()
  {
    return array(
      'order' => 'date DESC'
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'Email',
      'date' => 'Дата создания',
      'comment' => 'Коментарий',
      'result' => 'Результат',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('comment', $this->comment, true);
    $criteria->compare('result', $this->result, true);

    return $criteria;
  }
}