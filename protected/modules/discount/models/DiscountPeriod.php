<?php

namespace argilla\modules\discount\models;

/**
 * @method static DiscountPeriod model(string $class = __CLASS__)
 *
 * @property integer $parent_id
 */
class DiscountPeriod extends \SActiveRecord
{
  public function relations()
  {
    return array(
      'parent' => array(self::BELONGS_TO, Discount::class, 'parent_id'),
    );
  }
}