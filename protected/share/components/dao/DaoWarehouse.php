<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
Yii::import('frontend.share.components.ManyRecordInserter');
/**
 * Class DaoWarehouse
 */
class DaoWarehouse extends AbstractDao
{
  const WAREHOUSE_TABLE = '{{warehouse}}';

  const REMAINDER_TABLE = '{{remainder}}';

  public function getRemaindersByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy= null)
  {
    return $this->indexData($this->getAllRecords(self::REMAINDER_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getRemaindersByAttributes($attributes = array(), $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getRemaindersByCriteria($criteria, $useCache, $indexBy);
  }

  public function getWarehousesByAttributes($attributes = array(), $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::WAREHOUSE_TABLE, $criteria, $useCache), $indexBy);
  }

  public function insertWarehouse($data = array())
  {
    return $this->insertData(self::WAREHOUSE_TABLE, $data);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createRemaindersInsertor()
  {
    return new ManyRecordInserter(self::REMAINDER_TABLE, 500, ManyRecordInserter::REPLACE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createWarehousedInsertor()
  {
    return new ManyRecordInserter(self::WAREHOUSE_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  public function deleteRemainders($attributes = [])
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    $this->deleteData(self::REMAINDER_TABLE, $criteria);
  }
}