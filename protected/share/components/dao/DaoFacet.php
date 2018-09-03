<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');

class DaoFacet extends AbstractDao
{
  const FACETED_PARAMETER_TABLE = '{{faceted_parameter}}';

  const FACETED_SEARCH_TABLE = '{{faceted_search}}';

  const FACETED_VARIANT_TABLE = '{{faceted_variant}}';

  public function getParametersByAttributes($attributes = [], $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::FACETED_PARAMETER_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getParameterByAttributes($attributes = [], $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::FACETED_PARAMETER_TABLE, $criteria, $useCache);
  }

  public function getParametersByCriteria(CDbCriteria $criteria, $useCache = false)
  {
    return $this->getAllRecords(self::FACETED_PARAMETER_TABLE, $criteria, $useCache);
  }

  public function getVariantsByAttributes($attributes = [], $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::FACETED_VARIANT_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getVariantByAttributes($attributes = [], $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::FACETED_VARIANT_TABLE, $criteria, $useCache);
  }

  public function getFacets($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getAllRecords(self::FACETED_SEARCH_TABLE, $criteria, false);
  }

  public function insertUpdateVariant($parameter, $variant, $data)
  {
    return $this->insertUpdate(self::FACETED_VARIANT_TABLE, ['parameter' => $parameter, 'variant' => $variant], $data);
  }

  public function updateParameter($data, $attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    $this->updateData(self::FACETED_PARAMETER_TABLE, $data, $criteria);
  }

  public function deleteVariant($data)
  {
    $criteria = $this->createCriteriaByAttributes($data);
    $this->deleteData(self::FACETED_VARIANT_TABLE, $criteria);
  }
}