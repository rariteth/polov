<?php

namespace argilla\modules\discount\models;

use BDateTimePeriod;
use Yii, CMap;

Yii::import('backend.modules.banner.models.BDateTimePeriod');

/**
 * @method static BDiscountPeriod model(string $class = __CLASS__)
 *
 * @property integer $parent_id
 * @property BDiscount $promoCode
 */
class BDiscountPeriod extends BDateTimePeriod
{
  public function rules()
  {
    return CMap::mergeArray(parent::rules(), array(
      array('parent_id', 'required'),
      array('parent_id', 'numerical', 'integerOnly' => true),
      array('parent_id', 'safe', 'on' => 'search'),
    ));
  }

  public function relations()
  {
    return array(
      'parent' => array(self::BELONGS_TO, BDiscount::class, 'parent_id'),
    );
  }

  public function create($parentId)
  {
    $this->parent_id = $parentId;
    parent::create($parentId);
  }
}