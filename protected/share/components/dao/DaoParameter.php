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
 * Class DaoParameter
 */
class DaoParameter extends AbstractDao
{
  const GROUP_ROOT_ID = 1;

  const PARAMETER_NAME_TABLE = '{{product_param_name}}';

  const VARIANT_TABLE = '{{product_param_variant}}';

  const PARAMETER_TABLE = '{{product_param}}';

  const PARAMETER_ASSIGNMENT_TABLE = '{{product_param_assignment}}';

  /**
   * @param array $attributes
   * @param bool $useCache
   *
   * @return mixed
   */
  public function getVariantByAttributes(array $attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::VARIANT_TABLE, $criteria, $useCache);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getVariantsByAttributes(array $attributes, $useCache = false, $indexBy = 'id')
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getVariantsByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getVariantsByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    $records = $this->getAllRecords(self::VARIANT_TABLE, $criteria, $useCache);

    return $this->indexData($records, $indexBy);
  }

  /**
   * @param array $data
   *
   * @return mixed
   * @throws CDbException
   */
  public function insertVariant(array $data)
  {
    return $this->insertData(self::VARIANT_TABLE, $data);
  }

  /**
   * @param array $data
   * @param string $id
   */
  public function updateVariant(array $data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    $this->updateData(self::VARIANT_TABLE, $data, $criteria);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   *
   * @return array
   */
  public function getParameterNameByAttributes(array $attributes, $useCache = false, $alias = 't')
  {
    $criteria = $this->createCriteriaByAttributes($attributes, $alias);

    return $this->getOneRecord(self::PARAMETER_NAME_TABLE, $criteria, $useCache);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getParametersNameByAttributes(array $attributes, $useCache = false, $indexBy = 'id')
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getParametersNameByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getParametersNameByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy = null)
  {
    return $this->indexData($this->getAllRecords(self::PARAMETER_NAME_TABLE, $criteria, $useCache), $indexBy);
  }

  /**
   * @param $data
   *
   * @return int
   * @throws CDbException
   */
  public function insertParameterName($data)
  {
    return $this->insertData(self::PARAMETER_NAME_TABLE, $data);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   *
   * @return array
   */
  public function getParameterByAttributes(array $attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(static::PARAMETER_TABLE, $criteria, $useCache);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getParametersByAttributes(array $attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getParametersByCriteria($criteria, $useCache, $indexBy);
  }

  /**
   * @param CDbCriteria $criteria
   * @param bool $useCache
   * @param string|null $indexBy использовать это поле в качестве ключа в выходном массиве
   *
   * @return array
   */
  public function getParametersByCriteria(CDbCriteria $criteria, $useCache = false, $indexBy = 'id')
  {
    return $this->indexData($this->getAllRecords(static::PARAMETER_TABLE, $criteria, $useCache), $indexBy);
  }

  /**
   * @param $data
   *
   * @return array
   */
  public function insertParameter($data)
  {
    return $this->insertData(static::PARAMETER_TABLE, $data);
  }

  public function updateParameter($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(array('id' => $id));

    $this->updateData(static::PARAMETER_TABLE, $data, $criteria);
  }

  public function deleteParameters(array $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteData(static::PARAMETER_TABLE, $criteria);
  }

  public function deleteVariants(array $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->deleteData(static::VARIANT_TABLE, $criteria);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   *
   * @return array
   */
  public function getParameterGroupByAttributes(array $attributes, $useCache = false)
  {
    $attributes['parent'] = self::GROUP_ROOT_ID;

    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::PARAMETER_NAME_TABLE, $criteria, $useCache);
  }

  /**
   * @param array $attributes
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getParameterGroupsByAttributes(array $attributes, $useCache = false, $indexBy = null)
  {
    $attributes['parent'] = self::GROUP_ROOT_ID;

    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::PARAMETER_NAME_TABLE, $criteria, $useCache), $indexBy);
  }

  public function insertParameterGroup($data)
  {
    $data['parent'] = self::GROUP_ROOT_ID;

    return $this->insertData(static::PARAMETER_NAME_TABLE, $data);
  }

  public function insertParameterAssignment($data)
  {
    return $this->insertData(static::PARAMETER_ASSIGNMENT_TABLE, $data);
  }

  /**
   * @param int $chunk
   * @param string $mode
   *
   * @return ManyRecordInserter
   */
  public function createParameterInsertor($chunk = 1000, $mode = ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter(static::PARAMETER_TABLE, $chunk, $mode);
  }

  public function replaceParameters($data, $productIdList, $replacedParamNameIdList = [])
  {
    $groupedData = [];
    foreach($data as $datum)
    {
      if( array_search($datum['param_id'], $replacedParamNameIdList) === false )
        continue;

      if( array_search($datum['product_id'], $productIdList) === false )
        continue;

      $groupedData[$datum['product_id']][$this->createParamIndex($datum)] = $datum;
    }

    $condition = ['product_id' => $productIdList];
    if( !empty($replacedParamNameIdList) )
      $condition['param_id'] = $replacedParamNameIdList;

    $groupedLegacyData = [];
    foreach($this->getParametersByAttributes($condition) as $datum)
      $groupedLegacyData[$datum['product_id']][$this->createParamIndex($datum)] = $datum;

    $insertor = $this->createParameterInsertor();
    $deleteIdList = [];
    foreach($productIdList as $productId)
    {
      $updateIdList = [];
      $newData = Arr::get($groupedData, $productId);
      $legacyData = Arr::get($groupedLegacyData, $productId);

      if( empty($newData) && empty($legacyData) )
        continue;

      if( empty($newData) && !empty($legacyData) )
      {
        array_walk($legacyData, function ($legacyDatum) use (&$deleteIdList){
          $deleteIdList[$legacyDatum['id']] = $legacyDatum['id'];
        });
      }

      if( !empty($newData) && empty($legacyData) )
      {
        foreach($newData as $newDatum)
        {
          $insertor->addAttributes($newDatum);
        }
      }

      if( !empty($newData) && !empty($legacyData) )
      {
        foreach($newData as $index => $newDatum)
        {
          if( $legacyDatum = Arr::get($legacyData, $index) )
          {
            $updateIdList[$legacyDatum['id']] = $legacyDatum['id'];
          }
          else
          {
            $insertor->addAttributes($newDatum);
          }
        }

        array_walk($legacyData, function ($legacyDatum) use (&$deleteIdList, $updateIdList) {
          if( !isset($updateIdList[$legacyDatum['id']]) )
          {
            $deleteIdList[$legacyDatum['id']] = $legacyDatum['id'];
          }
        });
      }

      $insertor->save();
    }

    $insertor->save(true);
    if( !empty($deleteIdList) )
      $this->deleteParameters(['id' => $deleteIdList]);
  }

  private function createParamIndex($data)
  {
    $index = [];
    $index[] = $data['param_id'];
    $index[] = $data['variant_id'];
    if( !empty($data['value']))
      $index[] = $data['value'];

    return implode('_', $index);
  }
}