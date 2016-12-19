<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.filter.components.BFilterManager');
/**
 * Class BPromoCode
 * @method static BPromoCode model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $code
 * @property string $notice
 * @property integer $disposable
 * @property integer $used
 * @property integer $active
 * @property string $discount
 * @property string $max_product_discount_price
 *
 * @property BPromoCodePeriod[] $periods
 */
class BPromoCode extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('code', 'required'),
      //array('code', 'unique'),
      array('disposable, active', 'numerical', 'integerOnly' => true),
      array('code, notice', 'length', 'max' => 255),
      array('active', 'default', 'value' => 1),
      array('discount, max_product_discount_price', 'safe'),
      array('id, code, notice, disposable, active', 'safe', 'on' => 'search'),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, 'BPromoCodePeriod', 'promo_code_id'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'code' => 'Промо код',
      'notice' => 'Описание',
      'disposable' => 'Одноразовый',
      'discount' => 'Скидка (в %)',
      'active' => 'Действующий',
      'periods' => 'Временные интервалы',
      'period' => 'Срок действия',
      'used' => 'Использован (раз)',
      'max_product_discount_price' => 'Макс. сумма скидки (на 1 товар)'
    ));
  }

  public function getPeriod()
  {
    return BPromoCodePeriod::model()->periodsToString($this->periods);
  }

  protected function afterSave()
  {
    parent::afterSave();

    if( empty($this->periods) )
    {
      $period = new BPromoCodePeriod();
      $period->create($this->getPrimaryKey());
    }

    $filterManager = new BFilterManager();
    $filterManager->doAssociationBySourceModel($this, 'BProduct');
  }

  protected function afterDelete()
  {
    parent::afterDelete();

    $filterManager = new BFilterManager();
    $filterManager->clearBySourceModel($this);
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id);
    $criteria->compare('code', $this->code, true);
    $criteria->compare('notice', $this->notice, true);
    $criteria->compare('disposable', $this->disposable);
    $criteria->compare('active', $this->active);

    return $criteria;
  }
}