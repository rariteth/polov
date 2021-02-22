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
 * Class DaoProduct
 */
class DaoProduct extends AbstractDao
{
  const PRODUCT_TABLE = '{{product}}';

  /**
   * @param int $chunk
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createInsertor($chunk = 1000, $mode = ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter(self::PRODUCT_TABLE, $chunk, $mode);
  }

  public function createProductIterator($criteria = null, $chunkSize = 1000): SqlIterator
  {
    return parent::createTemplateIterator(self::PRODUCT_TABLE, $criteria, $chunkSize);
  }

  public function getProductByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::PRODUCT_TABLE, $criteria);
  }

  /**
   * @param $attributes
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getProductsByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getProductsByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getProductsByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    return $this->indexData($this->getAllRecords(self::PRODUCT_TABLE, $criteria, $useCache), $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getProductsWithoutModifications(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    $criteria->addCondition('t.parent IS NULL');
    return $this->getProductsByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getProductsWithModification(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    return $this->getProductsByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getModifications(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    $criteria->addCondition('NOT t.parent IS NULL');
    return $this->getProductsByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param $data
   * @param $id
   *
   * @return int
   * @throws CDbException
   */
  public function updateProduct($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(array('id' => $id));

    return $this->updateData(self::PRODUCT_TABLE, $data, $criteria);
  }

  /**
   * @param $data
   * @param CDbCriteria $criteria
   *
   * @return int
   * @throws CDbException
   */
  public function updateProductByCriteria($data, CDbCriteria $criteria)
  {
    return $this->updateData(self::PRODUCT_TABLE, $data, $criteria);
  }

  /**
   * @param $data
   *
   * @return mixed
   */
  public function insertProduct($data)
  {
    return $this->insertData(self::PRODUCT_TABLE, $data);
  }

  public function countProducts(CDbCriteria $criteria)
  {
    $criteria->join = 'JOIN '.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE.' AS a ON t.id = a.product_id '.$criteria->join;

    return $this->count(self::PRODUCT_TABLE, $criteria);
  }

  public function deleteProductsByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteData(self::PRODUCT_TABLE, $criteria);
  }
}