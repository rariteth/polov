<?php

namespace argilla\modules\promoCode\models;

use BActiveRecord, Yii;
use SActiveRecord;

/**
 * Class PromoCodePeriod
 *
 * @method static PromoCodePeriod model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $promo_code_id
 * @property integer $position
 * @property string $date_from
 * @property string $date_to
 * @property string $name
 */
class PromoCodePeriod extends SActiveRecord
{

}