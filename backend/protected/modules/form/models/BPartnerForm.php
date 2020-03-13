<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BPartnerForm model(string $class = __CLASS__)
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
class BPartnerForm extends BActiveRecord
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
      array('phone', 'required'),
      array('name, phone, email', 'length', 'max' => 255),
      array('email', 'email'),
      array('date, comment, comment_inner', 'safe'),
      array('id, date, name, phone, email, comment, comment_inner', 'safe', 'on' => 'search'),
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
      'date' => 'Дата',
      'name' => 'Имя',
      'phone' => 'Телефон',
      'email' => 'E-mail',
      'comment' => 'Комментарий',
      'comment_inner' => 'Внутренний комментарий',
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
    $criteria->compare('date', $this->date, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('comment', $this->comment, true);
    $criteria->compare('comment_inner', $this->comment_inner, true);

    return $criteria;
  }
}