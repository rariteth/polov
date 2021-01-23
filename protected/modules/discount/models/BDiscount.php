<?php

namespace argilla\modules\discount\models;

use argilla\modules\discount\models\Discount;
use BackendActiveRecordTrait;
use BActiveRecord, Yii;
use CDbCriteria;
use CMap;

Yii::import('backend.modules.filter.components.BFilterManager');
/**
 * Class BDiscount
 * @method static BDiscount model(string $class = __CLASS__)
 * @property integer $id
 * @property string $notice
 * @property string $discount_percent
 * @property integer $active
 * @property integer $for_all_products
 * @property BDiscountPeriod[] $periods
 */
class BDiscount extends Discount
{
  use BackendActiveRecordTrait;

  public function behaviors()
  {
    return [
      'FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'
    ];
  }

  public function rules()
  {
    return [
      ['discount_percent', 'required'],
      ['notice, name', 'length', 'max' => 255],
      ['active, for_all_products', 'safe']
    ];
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, BDiscountPeriod::class, 'parent_id', 'order' => 'position'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Название',
      'discount_percent' => 'Скидка (в %)',
      'active' => 'Активна',
      'notice' => 'Описание',
      'period' => 'Период',
      'periods' => 'Период',
      'for_all_products' => 'Для всех продуктов',
    ));
  }


  public function getPeriod()
  {
    return BDiscountPeriod::model()->periodsToString($this->periods);
  }

  protected function afterSave()
  {
    parent::afterSave();

    if( empty($this->periods) )
    {
      $period = new BDiscountPeriod();
      $period->create($this->getPrimaryKey());
    }
  }
}