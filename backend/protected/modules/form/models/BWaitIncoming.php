<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE

 * @method static BWaitIncoming model(string $class = __CLASS__)

 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $product_name
 * @property integer $product_id
 * @property integer $offer_id
 * @property string $result
 * @property string $date
 */
class BWaitIncoming extends BActiveRecord
{
  public function tableName()
  {
    return '{{wait_incoming_form}}';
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
      array('name, email', 'required'),
      array('name, email', 'length', 'max' => 255),
      array('email', 'email'),
      array('product_name, result, date', 'safe'),

      array('id, name, email, result, date, product_name', 'safe', 'on' => 'search'),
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
      'result' => 'Примечание менажера',
      'product_name' => 'Продукт'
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
    $criteria->compare('email', $this->email, true);
    $criteria->compare('product_name', $this->product_name, true);
    $criteria->compare('result', $this->result, true);
    $criteria->compare('date', $this->date, true);

    return $criteria;
  }
}