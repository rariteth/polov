<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.behaviors.dao.AbstractDaoBehavior');
class DaoOfferBehavior extends AbstractDaoBehavior
{
  const OFFER_TABLE = '{{product_offer}}';

  const OFFER_PARAMETER_TABLE = '{{product_offer_param}}';

  /**
   * @param $attributes
   * @param $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getOffersByAttributes($attributes, $useCache, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::OFFER_TABLE, $criteria, $useCache), $indexBy);
  }

  public function insertOffer($data)
  {
    return $this->insertData(self::OFFER_TABLE, $data);
  }
}