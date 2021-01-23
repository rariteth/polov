<?php

namespace argilla\modules\discount\models;

/**
 * Class Discount
 * @property DiscountPeriod[] $periods
 * @property integer $id
 * @property string $notice
 * @property string $discount_percent
 * @property integer $active
 * @property integer $for_all_products
 */
class Discount extends \SActiveRecord
{
  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, DiscountPeriod::class, 'parent_id'),
    );
  }
}