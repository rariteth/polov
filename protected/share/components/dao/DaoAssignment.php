<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.share.helpers.Arr');
Yii::import('share.components.CurrentTransaction');

class DaoAssignment extends AbstractDao
{
  const PRODUCT_ASSIGNMENT_TABLE = '{{product_assignment}}';
  
  const PRODUCT_TREE_ASSIGNMENT_TABLE = '{{product_tree_assignment}}';
  
  const PRODUCT_PARTITION_TABLE = '{{product_partition}}';
  
  const PRODUCT_SECTION_TABLE = '{{product_section}}';
  
  const PRODUCT_TYPE_TABLE = '{{product_type}}';
  
  const PRODUCT_CATEGORY_TABLE = '{{product_category}}';
  
  const PRODUCT_COLLECTION_TABLE = '{{product_collection}}';
  
  protected $assignments;
  
  /**
   * @throws CDbException
   */
  public function refreshAssignmentVisible()
  {
    $structureTables = $this->getStructureTables();
    
    $invisibleIdList = array_map(function ($table) {
      $criteria = new CDbCriteria();
      $criteria->select = 'id';
      $criteria->compare('visible', 0);
      $invisibleIdList = array_keys(Arr::indexBy($this->getStructureElementsByCriteria($table, $criteria), 'id'));
      
      return $invisibleIdList;
    }, $structureTables);
    $commands = [];
    
    // Включаем видимость у всех
    $commands[] = $this->builder->createUpdateCommand(self::PRODUCT_ASSIGNMENT_TABLE, ['visible' => 1], new CDbCriteria());
    
    // Выключаем видимость у кого тербуется
    foreach($invisibleIdList as $element => $idList)
    {
      if( empty($idList) )
        continue;
      
      $criteria = new CDbCriteria();
      $criteria->condition = SqlHelper::createFastInCondition($element.'_id', $idList, SqlHelper::INT_TYPE);
      $commands[] = $this->builder->createUpdateCommand(self::PRODUCT_ASSIGNMENT_TABLE, ['visible' => 0], $criteria);
    }
    
    $currentTransaction = new CurrentTransaction();
    $currentTransaction->beginTransaction();
    array_map(function (CDbCommand $command) {
      $command->execute();
    }, $commands);
    $currentTransaction->commitTransaction();
  }
  
  private function getStructureTables()
  {
    $table = $this->builder->getSchema()->getTable(self::PRODUCT_ASSIGNMENT_TABLE);
    $columns = $table->columns;
    unset($columns['id'], $columns['product_id'], $columns['visible'], $columns['default_select']);
    
    array_keys($table->columns);
    $structureTables = array_map(function ($value) {
      return '{{product_'.str_replace('_id', '', $value).'}}';
    }, array_keys($columns));
    
    $structure = array_map(function ($value) {
      return str_replace('_id', '', $value);
    }, array_keys($columns));
    
    return array_combine($structure, $structureTables);
  }
  
  /**
   * @param array $list
   *
   * @return array
   * @throws Exception
   */
  public function getStructureList($list = [])
  {
    $output = [];
    foreach($list as $element)
    {
      $output[$element] = Arr::indexBy($this->getStructureElements('{{product_'.$element.'}}', []), 'id');
    }
    
    return $output;
  }
  
  /**
   * @param array $structure ['partition', 'section', 'type', 'category']
   * @param bool $visibleOnly
   *
   * @return mixed
   * @throws Exception
   */
  public function getAssignmentByStructure(array $structure, $dopCriteria = null, $visibleOnly = true)
  {
    $key = serialize($structure);
    
    if( isset($this->assignments[$key]) )
      return $this->assignments[$key];
    
    $structureData = [];
    $tableList = array_combine($structure, array_map(function ($value) {
      return "{{product_{$value}}}";
    }, $structure));
    $conditionAttributes = [];
    if( $visibleOnly )
      $conditionAttributes['visible'] = 1;
    foreach($tableList as $structureItem => $table)
    {
      $structureData[$structureItem] = Arr::indexBy($this->getStructureElements($table, $conditionAttributes), 'id');
    }
    
    $criteria = new CDbCriteria();
    
    if( $visibleOnly )
      $criteria->addCondition('t.visible = 1');
    
    $criteria->distinct = true;
    $filedList = array_combine($structure, array_map(function ($value) {
      return "`{$value}_id` AS `{$value}`";
    }, $structure));
    $criteria->select = implode(', ', $filedList);
    
    if($dopCriteria)
      $criteria->mergeWith($dopCriteria);
    
    $assignments = [];
    foreach($this->getAssignmentsRawByIterator($criteria) as $assignment)
      $assignments[json_encode($assignment)] = $assignment;
    
    $this->assignments[$key] = [];
    foreach($assignments as $assignmentItem)
    {
      $data = [];
      
      foreach($assignmentItem as $element => $id)
      {
        //$data[$element.'_id'] = $id;
        if( isset($structureData[$element][$id]) )
        {
          foreach($structureData[$element][$id] as $field => $value)
          {
            $data[$element.'_'.$field] = $value;
          }
        }
      }
      
      $this->assignments[$key][] = $data;
    }
    
    return $this->assignments[$key];
  }
  
  public function getStructureElementsByCriteria($table, $criteria, $useCache = false)
  {
    return $this->getAllRecords($table, $criteria, $useCache);
  }
  
  /**
   * @param $table
   * @param $attributes
   * @param bool $useCache
   *
   * @return mixed
   */
  public function getStructureElements($table, $attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->getStructureElementsByCriteria($table, $criteria, $useCache);
  }
  
  /**
   * @param $table
   * @param $attributes
   * @param bool $useCache
   *
   * @return mixed
   */
  public function getStructureElement($table, $attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->getOneRecord($table, $criteria, $useCache);
  }
  
  /**
   * @param $table
   * @param $data
   *
   * @return mixed
   * @throws CDbException
   */
  public function insertStructureElement($table, $data)
  {
    return $this->insertData($table, $data);
  }
  
  public function updateStructureElement($table, $data, $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->updateData($table, $data, $criteria);
  }
  
  /**
   * @param $attributes
   * @param bool $useCache
   *
   * @return array
   */
  public function getAssignmentsTree($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->getAllRecords(self::PRODUCT_TREE_ASSIGNMENT_TABLE, $criteria, $useCache);
  }
  
  public function saveAssignmentTree($data)
  {
    return $this->insertData(self::PRODUCT_TREE_ASSIGNMENT_TABLE, $data);
  }
  
  public function saveAssignment($data)
  {
    return $this->insertData(self::PRODUCT_ASSIGNMENT_TABLE, $data);
  }
  
  /**
   * @param int $chunk
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createAssignmentInsertor($chunk = 1000, $mode = ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter(self::PRODUCT_ASSIGNMENT_TABLE, $chunk, $mode);
  }
  
  public function getVisibleAssignments(CDbCriteria $defaultCriteria = null)
  {
    $defaultCriteria = is_null($defaultCriteria) ? new CDbCriteria() : $defaultCriteria;
    $defaultCriteria->addCondition('a.visible = 1');
    $defaultCriteria->addCondition('product.visible = 1');
    
    return $this->getAssignments($defaultCriteria);
  }
  
  public function getAssignments(CDbCriteria $defaultCriteria = null)
  {
    $criteria = $this->buildCriteria($defaultCriteria);
    
    $key = SqlHelper::getCacheKeyByCriteria($criteria);
    
    if( !isset($this->assignments[$key]) )
    {
      $this->assignments[$key] = $this->getAssignmentsRaw($criteria, 'a');
    }
    
    return $this->assignments[$key];
  }
  
  public function getAssignmentsRawByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->getAssignmentsRaw($criteria);
  }
  
  public function getAssignmentsRaw(CDbCriteria $criteria, $alias = 't')
  {
    $command = Yii::app()->db->commandBuilder->createFindCommand(self::PRODUCT_ASSIGNMENT_TABLE, $criteria, $alias);
    
    return $command->queryAll();
  }
  
  public function getAssignmentsRawByIterator(CDbCriteria $criteria, $alias = 't')
  {
    Yii::import('frontend.share.components.SqlIterator');
    
    $criteria->alias = $alias;
    
    $count = Yii::app()->db->commandBuilder->createCountCommand(self::PRODUCT_ASSIGNMENT_TABLE, $criteria)->queryScalar();
    
    $iterator = new SqlIterator($criteria, self::PRODUCT_ASSIGNMENT_TABLE, 10000, null, $count);
    foreach($iterator as $item)
      if( $item )
        yield $item;
  }
  
  public function clearAssignmentsCache()
  {
    $this->assignments = null;
  }
  
  public function deleteAssignmentsByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);
    
    return $this->deleteData(self::PRODUCT_ASSIGNMENT_TABLE, $criteria);
  }
  
  private function buildCriteria(CDbCriteria $defaultCriteria = null)
  {
    $criteria = new CDbCriteria(array('distinct' => true));
    
    $criteria->select = array(
      'a.section_id, a.category_id, a.type_id, a.partition_id',
      'partition.name AS partition_name, partition.url AS partition_url, partition.position AS partition_position',
      'section.name AS section_name, section.url AS section_url, section.position AS section_position',
      'type.name AS type_name, type.url AS type_url, type.position AS type_position',
      'category.name AS category_name, category.url AS category_url, category.position AS category_position',
      //'collection.name AS collection_name, collection.url AS collection_url, collection.position AS collection_position',
    );
    
    $join = array(
      'partition' => self::PRODUCT_PARTITION_TABLE,
      'section' => self::PRODUCT_SECTION_TABLE,
      'type' => self::PRODUCT_TYPE_TABLE,
      'category' => self::PRODUCT_CATEGORY_TABLE,
      //'collection' => self::PRODUCT_COLLECTION_TABLE,
      'product' => DaoProduct::PRODUCT_TABLE,
    );
    
    array_walk($join, function (&$value, $key) {
      $value = PHP_EOL.'LEFT OUTER JOIN `'.$value.'` AS `'.$key.'` ON `'.$key.'`.id = a.'.$key.'_id';
    });
    
    $criteria->join = implode(" ", $join);
    $criteria->distinct = true;
    
    if( $defaultCriteria !== null )
      $criteria->mergeWith($defaultCriteria);
    
    return $criteria;
  }
}
