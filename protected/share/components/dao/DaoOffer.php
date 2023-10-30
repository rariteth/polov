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
   * @param CDbCriteria $criteria
   * @param $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getOffersByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    return $this->indexData($this->getAllRecords(self::OFFER_TABLE, $criteria, $useCache), $indexBy);
  }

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

    return $this->getOffersByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param $data
   *
   * @return mixed
   * @throws CDbException
   */
  public function insertOffer($data)
  {
    return $this->insertData(self::OFFER_TABLE, $data);
  }

  /**
   * @param $data
   * @param $id
   *
   * @return int
   * @throws CDbException
   */
  public function updateOffer($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(array('id' => $id));

    return $this->updateData(self::OFFER_TABLE, $data, $criteria);
  }

  /**
   * @param $data
   * @param CDbCriteria $criteria
   *
   * @return int
   * @throws CDbException
   */
  public function updateOfferByCriteria($data, CDbCriteria $criteria)
  {
    return $this->updateData(self::OFFER_TABLE, $data, $criteria);
  }

  /**
   * @param $attributes
   *
   * @return int
   * @throws CDbException
   */
  public function deleteOffersByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteData(self::OFFER_TABLE, $criteria);
  }

  /**
   * @param int $chunk
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createInsertor($chunk = 1000, $mode = ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter(self::OFFER_TABLE, $chunk, $mode);
  }
    
    
  public function createOfferIterator($criteria = null, $chunkSize = 1000): SqlIterator
  {
    return parent::createTemplateIterator(self::OFFER_TABLE, $criteria, $chunkSize);
  }
}