<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.components.SqlIterator');

class DaoCommon extends AbstractDao
{
  protected $table;

  public function __construct($table, CDbConnection $dbConnection = null)
  {
    $this->table = $table;

    parent::__construct($dbConnection);
  }

  public function isTableExists()
  {
    $fullTableName = SqlHelper::insertTablePrefix($this->table);
    if( array_search($fullTableName, $this->builder->schema->tableNames) !== false )
      return true;

    return false;
  }

  public function insertOrUpdate($keys, $data)
  {
    return parent::insertUpdate($this->table, $keys, $data);
  }

  public function getAll($attributes = [])
  {
    $criteria = parent::createCriteriaByAttributes($attributes);
    return parent::getAllRecords($this->table, $criteria);
  }

  public function getAllCriteria(CDbCriteria $criteria)
  {
    return parent::getAllRecords($this->table, $criteria);
  }

  public function getOne($attributes = [])
  {
    $criteria = parent::createCriteriaByAttributes($attributes);
    return parent::getOneRecord($this->table, $criteria);
  }

  /**
   * @param int $chunk
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createInsertor($chunk = 1000, $mode =  ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter($this->table, $chunk, $mode, $this->dbConnection);
  }

  /**
   * @param CDbCriteria $criteria
   * @param int $chunkSize
   *
   * @return SqlIterator
   */
  public function createIterator($criteria = null, $chunkSize = 1000)
  {
    $criteria = is_null($criteria) ? new CDbCriteria() : $criteria;

    $iterator = new SqlIterator($criteria, $this->table, $chunkSize, $this->dbConnection);

    return $iterator;
  }

  /**
   * @param array $attributes
   *
   * @return int
   * @internal param CDbCriteria $criteria
   */
  public function delete($attributes)
  {
    $criteria = parent::createCriteriaByAttributes($attributes);

    return parent::deleteData($this->table, $criteria);
  }

  public function insert($data)
  {
    return parent::insertData($this->table, $data);
  }

  public function update($keys, $data)
  {
    $criteria = parent::createCriteriaByAttributes($keys);

    return parent::updateData($this->table, $data, $criteria);
  }

  public function updateByCriteria($data, CDbCriteria $criteria)
  {
    return parent::updateData($this->table, $data, $criteria);
  }
}