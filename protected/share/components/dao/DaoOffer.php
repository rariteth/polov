<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
/**
 * Class DaoOffer
 */
class DaoOffer extends AbstractDao
{
  const OFFER_TABLE = '{{product_offer}}';

  /**
   * @param $attributes
   * @param $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getOffersByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::OFFER_TABLE, $criteria, $useCache), $indexBy);
  }

  public function insertOffer($data)
  {
    return $this->insertData(self::OFFER_TABLE, $data);
  }

  public function updateOffer($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(array('id' => $id));

    return $this->updateData(self::OFFER_TABLE, $data, $criteria);
  }

  public function updateOfferByCriteria($data, CDbCriteria $criteria)
  {
    return $this->updateData(self::OFFER_TABLE, $data, $criteria);
  }

  public function deleteOffersByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteData(self::OFFER_TABLE, $criteria);
  }
}