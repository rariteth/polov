<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE

 * @method static BBuyCheaper model(string $class = __CLASS__)

 * @property string $id
 * @property string $phone
 * @property string $date
 * @property string $notice
 * @property string $name
 * @property string $articul
 * @property string $url
 */
class BBuyCheaper extends BActiveRecord
{
  public function tableName()
  {
    return '{{buy_cheaper_form}}';
  }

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
      array('phone, notice', 'length', 'max' => 255),
      array('date', 'safe'),
      array('id, phone, date, notice', 'safe', 'on' => 'search'),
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
      'phone' => 'Телефон',
      'date' => 'Дата',
      'notice' => 'Примечание',
      'name' => 'Продукт',
      'articul' => 'Артикул',
      'url' => 'Url',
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
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('notice', $this->notice, true);

    return $criteria;
  }
}