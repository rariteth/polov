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

  public function getVariantsByAttributes($attributes = [], $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::FACETED_VARIANT_TABLE, $criteria, $useCache), $indexBy);
  }
}