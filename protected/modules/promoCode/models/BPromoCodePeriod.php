<?php

namespace argilla\modules\promoCode\models;

use BActiveRecord, Yii;
use BDateTimePeriod;
use CMap;

/**
 * @method static BPromoCodePeriod model(string $class = __CLASS__)
 *
 * @property integer $promo_code_id
 * @property BPromoCode $promoCode
 */
class BPromoCodePeriod extends BDateTimePeriod
{
  public function rules()
  {
    return CMap::mergeArray(parent::rules(), array(
      array('promo_code_id', 'required'),
      array('promo_code_id', 'numerical', 'integerOnly' => true),
      array('promo_code_id', 'safe', 'on' => 'search'),
    ));
  }

  public function relations()
  {
    return array(
      'promoCode' => array(self::BELONGS_TO, 'BPromoCode', 'promo_code_id'),
    );
  }

  public function create($parentId)
  {
    $this->promo_code_id = $parentId;
    parent::create($parentId);
  }
}