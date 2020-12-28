<?php

namespace argilla\modules\promoCode\models;

use BActiveRecord, Yii;
use CDbCriteria;
use CMap;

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
 * @property integer $type
 *
 * @property BPromoCodePeriod[] $periods
 */
class BPromoCode extends BActiveRecord
{
  const TYPE_NORMAL = 0;

  public function behaviors()
  {
    return [
      'FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'
    ];
  }

  public function rules()
  {
    return array(
      array('code', 'required'),
      //array('code', 'unique'),
      array('disposable, active', 'numerical', 'integerOnly' => true),
      array('code, notice', 'length', 'max' => 255),
      array('active', 'default', 'value' => 1),
      array('type', 'default', 'value' => self::TYPE_NORMAL),
      array('type, for_all_products', 'numerical', 'integerOnly' => true),
      array('discount, max_product_discount_price', 'safe'),
      array('id, code, notice, disposable, active, type', 'safe', 'on' => 'search'),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, BPromoCodePeriod::class, 'promo_code_id', 'order' => 'position'),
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
      'max_product_discount_price' => 'Макс. сумма скидки (на 1 товар)',
      'type' => 'Тип',
      'for_all_products' => 'Для всех продуктов'
    ));
  }

  public static function getTypeLabels()
  {
    return [
      self::TYPE_NORMAL => 'Обычный',
    ];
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
    $criteria->compare('type', $this->type);

    return $criteria;
  }
}