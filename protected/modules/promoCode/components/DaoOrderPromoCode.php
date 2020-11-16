<?php

namespace argilla\modules\promoCode\components;

use AbstractDao;
use Arr;
use Yii;

Yii::import('frontend.share.components.dao.AbstractDao');
/**
 * Class DaoOrderPromoCode
 */
class DaoOrderPromoCode extends AbstractDao
{
  const ORDER_PROMO_CODE_TABLE = '{{order_promo_code}}';

  public function insertOrderPromoCode($data)
  {
    $this->insertData(self::ORDER_PROMO_CODE_TABLE, $data);
  }

  public function getOrderPromoCodes($attributes = [], $cache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return Arr::indexBy($this->getAllRecords(self::ORDER_PROMO_CODE_TABLE, $criteria, $cache), $indexBy);
  }
}