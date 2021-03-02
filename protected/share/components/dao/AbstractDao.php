<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.helpers.SqlHelper');

class AbstractDao
{
  /**
   * @var CDbCommandBuilder $builder
   */
  protected $builder;

  protected $cache;

  protected $dbConnection;

  public function __construct(CDbConnection $dbConnection = null)
  {
    if( !$dbConnection )
      $dbConnection = Yii::app()->db;

    $this->dbConnection = $dbConnection;

    $this->builder = new CDbCommandBuilder($dbConnection->getSchema());
  }

  public function getCommandBuilder(): CDbCommandBuilder
  {
    return $this->builder;
  }

  /**
   * @param $table
   * @param CDbCriteria $criteria
   * @param int $chunkSize
   *
   * @return SqlIterator
   */
  protected function createTemplateIterator($table, $criteria = null, $chunkSize = 1000): SqlIterator
  {
    $criteria = is_null($criteria) ? new CDbCriteria() : $criteria;

    $iterator = new SqlIterator($criteria, $table, $chunkSize, $this->dbConnection);

    return $iterator;
  }

  /**
   * @param array $array
   * @param string $index
   *
   * @return array
   */
  protected final function indexData(array $array, $index)
  {
    return Arr::indexBy($array, $index);
  }

  /**
   * @param array $attributes
   * @param null $alias
   *
   * @return CDbCriteria
   */
  protected final function createCriteriaByAttributes(array $attributes, $alias = null)
  {
    $criteria = new CDbCriteria();

    if (!empty($alias))
      $criteria->alias = $alias;

    foreach($attributes as $name => $value)
    {
        // Поля, названия которых совпадают со спецсловами MySql
        if ( !empty($criteria->alias) && (0 !== strpos($name, $criteria->alias . '.')) )
        {
            $name = $criteria->alias . '.' . $name;
        }

        if (!is_array($value))
        {
          if( !is_null($value) )
            $criteria->compare($name, $value);
          else // null Опасное значение для update, будет пустая критерия выбирающая все
            $criteria->compare($name, 0);
        }
        else
        {
            $criteria->addInCondition($name, $value);
        }
    }

    return $criteria;
  }

  /**
   * @param string $table
   * @param CDbCriteria $criteria
   * @param bool $cache
   *
   * @return array
   */
  protected final function getAllRecords($table, CDbCriteria $criteria, $cache = false)
  {
    return $this->innerGetRecords($table, $criteria, $cache, 'queryAll');
  }

  /**
   * @param string $table
   * @param CDbCriteria $criteria
   * @param bool $cache
   *
   * @return array
   */
  protected final function getOneRecord($table, CDbCriteria $criteria, $cache = false)
  {
    return $this->innerGetRecords($table, $criteria, $cache, 'queryRow');
  }

  /**
   * @param null|string $table
   */
  protected final function clearCache($table = null)
  {
    if($table)
      unset($this->cache[$table]);
    else
      $this->cache = null;
  }

  /**
   * @param string $table
   * @param array $data
   *
   * @return mixed
   * @throws CDbException
   */
  protected final function insertData($table, $data)
  {
    $this->clearCache($table);
    $this->builder->createInsertCommand($table, $data)->execute();
    return $this->builder->getLastInsertID($table);
  }

  /**
   * @param string $table
   * @param array $data
   * @param CDbCriteria $criteria
   *
   * @return int
   * @throws CDbException
   */
  protected final function updateData($table, $data, CDbCriteria $criteria)
  {
    $this->clearCache($table);
    return $this->builder->createUpdateCommand($table, $data, $criteria)->execute();
  }

  /**
   * @param string $table
   * @param CDbCriteria $criteria
   *
   * @return int
   * @throws CDbException
   */
  protected final function deleteData($table, CDbCriteria $criteria)
  {
    $this->clearCache($table);
    return $this->builder->createDeleteCommand($table, $criteria)->execute();
  }

  protected final function count($table, CDbCriteria $criteria)
  {
    return Arr::reset($this->builder->createCountCommand($table, $criteria)->queryRow());
  }

  /**
   * @param $table
   * @param $keys
   * @param $data
   *
   * @return integer
   * @throws CDbException
   */
  protected final function insertUpdate($table, $keys, $data)
  {
    $all = array_merge($keys, $data);
    $sql = "INSERT INTO ".$table."(".implode(', ', array_keys($all)).")";

    $paramKeys = [];
    $counter = 0;
    foreach($keys as $item)
    {
      $paramKeys[':param'.$counter++] = $item;
    }

    $paramData = [];
    $updateParams = [];
    foreach($data as $key => $item)
    {
      $index = ':param'.$counter++;
      $paramData[$index] = $item;
      $updateParams[] = $key.' = '.$index;
    }

    $allParams = array_merge($paramKeys, $paramData);
    $sql .= " VALUES (".implode(', ', array_keys($allParams)).")";

    if( !empty($updateParams) )
    {
      $sql .= " ON DUPLICATE KEY UPDATE ".implode(', ', $updateParams);
    }

    $command = $this->builder->createSqlCommand($sql, $allParams);
    $command->execute();

    $this->clearCache($table);

    return $this->builder->getLastInsertID($table);
  }

  /**
   * @param string $table
   * @param CDbCriteria $criteria
   * @param bool $cache
   * @param $getDataMethod
   *
   * @return mixed
   */
  private function innerGetRecords($table, CDbCriteria $criteria, $cache = false, $getDataMethod)
  {
    $command = $this->builder->createFindCommand($table, $criteria);
    $callback = array($command, $getDataMethod);

    if( $cache )
    {
      $key = SqlHelper::getCacheKeyByCriteria($criteria);

      if( !isset($this->cache[$table]) )
        $this->cache[$table] = array();

      if( !isset($this->cache[$table][$key]) )
        $this->cache[$table][$key] = call_user_func($callback);

      return $this->cache[$table][$key];
    }
    else
    {
      return call_user_func($callback);
    }
  }
}