<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SActiveDataProvider extends CActiveDataProvider
{
  public $relations = [];

  public $assignmentFields = [];

  public function fetchData()
  {
    $data = parent::fetchData();

    $this->setData($data);
    $this->afterFetchData();

    return $data;
  }

  public function afterFetchData()
  {
    if( $this->hasEventHandler('onAfterFetchData') )
      $this->onAfterFetchData(new CEvent($this));
  }

  public function onAfterFetchData($event)
  {
    if( !empty($this->relations) )
    {
      foreach($this->relations as $relation)
        $this->setRelations($relation);
    }

    if( !empty($this->assignmentFields) )
      $this->setAssignments();

    $this->raiseEvent('onAfterFetchData', $event);
  }


  /**
   * @param string $fk
   * @param CActiveRecord $className
   * @param array $keys
   * @param CDbCriteria $criteria
   *
   * @return CActiveRecord[]
   */
  public function findRecords($fk, $className, array $keys = null, CDbCriteria $criteria = null)
  {
    if( !isset($criteria) )
    {
      $criteria = new CDbCriteria();
    }

    $criteria->addInCondition($fk, isset($keys) ? $keys : $this->getKeys(true));

    return $className::model()->findAll($criteria);
  }

  protected function setAssignments()
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $this->getKeys(true));
    $daoAssignment = new DaoAssignment;
    $productAssignments = $daoAssignment->getAssignmentsRaw($criteria);

    foreach($this->assignmentFields as $assignment)
    {
      $this->setAssignment($productAssignments, $assignment);
    }
  }


  protected function setAssignment($productAssignments, $modelName)
  {
    $models = [];
    $assignments = [];
    $assignmentsKeys = [];

    foreach($productAssignments as $item)
    {
      $assignments[$item['product_id']][$item[$modelName.'_id']] = $item[$modelName.'_id'];
      $assignmentsKeys[$item[$modelName.'_id']] = $item[$modelName.'_id'];
    }

    $prefix = Yii::app()->params['mode'] === "backend" ? 'B' : '';
    $records = $this->findRecords('id', $prefix.'Product'.ucfirst($modelName), $assignmentsKeys, new CDbCriteria(array('index' => 'id')));

    foreach($assignments as $productId => $items)
    {
      if( count($items) > 1 )
      {
        foreach($items as $assignmentId)
        {
          $models[$productId][] = Arr::get($records, $assignmentId, null);
        }
      }
      else
      {
        $models[$productId] = Arr::get($records, reset($items), null);
      }
    }

    $this->setRecords($modelName, $models);
  }

  protected function setRelations($relationName)
  {
    /**
     * @var CActiveRelation $relation
     */
    $relation = $this->model->getMetaData()->relations[$relationName];
    $foreignKey = is_array($relation->foreignKey) ? key($relation->foreignKey) : $relation->foreignKey;
    $foreignKeyList = [];
    foreach($this->getData() as $data)
    {
      $foreignKeyList[$data->id] = $data->{$foreignKey};
    }

    /**
     * @var CActiveRecord $model
     */
    $model = new $relation->className;
    $relationPk = $model->getTableSchema()->primaryKey;
    $records = $this->findRecords($relationPk, $relation->className, $foreignKeyList);

    $models = [];
    foreach($records as $record)
    {
      $index = array_search($record[$relationPk], $foreignKeyList);

      if( $relation instanceof CHasManyRelation )
      {
        $models[$index][] = $record;
      }
      else
      {
        $models[$index] = $record;
      }
    }

    $this->setRecords($relationName, $models);
  }

  /**
   * @param string $modelName
   * @param CActiveRecord[] $models
   */
  protected function setRecords($modelName, array $models)
  {
    /**
     * @var CActiveRecord $item
     */
    foreach($this->getData() as $item)
    {
      $records = Arr::get($models, $item->id, array(null));

      if( is_object($records) )
      {
        $useIndex = false;
        $records = array($records);
      }

      foreach($records as $model)
      {
        $item->addRelatedRecord($modelName, $model, isset($useIndex) ? $useIndex : true);
      }
    }
  }
}