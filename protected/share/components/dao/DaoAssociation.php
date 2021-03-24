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
 * Class DaoAssociation
 */
class DaoAssociation extends AbstractDao
{
  const ASSOCIATION_TABLE = '{{association}}';

  public function insertAssociation(array $data)
  {
    return $this->insertData(self::ASSOCIATION_TABLE, $data);
  }

  public function getAssociationByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::ASSOCIATION_TABLE, $criteria, $useCache);
  }

  public function getAssociationsByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getAllRecords(self::ASSOCIATION_TABLE, $criteria, $useCache);
  }

  public function getAssociationsByCriteria(CDbCriteria $criteria, $useCache = false)
  {
    return $this->getAllRecords(self::ASSOCIATION_TABLE, $criteria, $useCache);
  }

  /**
   * @param int $insertChunkSize
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createInsertor($insertChunkSize = 1000, $mode = ManyRecordInserter::INSERT_IGNORE_INTO_MODE)
  {
    return new ManyRecordInserter(self::ASSOCIATION_TABLE, $insertChunkSize, $mode);
  }

  public function deleteAssociationByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteAssociationByCriteria($criteria);
  }

  public function deleteAssociationByCriteria(CDbCriteria $criteria)
  {
    return $this->deleteData(self::ASSOCIATION_TABLE, $criteria);
  }

  public function deleteAssociationsByModel(CActiveRecord $model)
  {
    $className = get_class($model);
    $primaryKey = $model->primaryKey;
    $criteria = new CDbCriteria();
    $criteria->addColumnCondition([
      'src' => $className,
      'src_id' => $primaryKey,
    ]);
    $criteria->addColumnCondition([
      'src_frontend' => $className,
      'src_id' => $primaryKey,
    ], 'AND', 'OR');
    $criteria->addColumnCondition([
      'dst' => $className,
      'dst_id' => $primaryKey,
    ], 'AND', 'OR');
    $criteria->addColumnCondition([
      'dst_frontend' => $className,
      'dst_id' => $primaryKey,
    ], 'AND', 'OR');

    return $this->deleteData(self::ASSOCIATION_TABLE, $criteria);
  }
}