<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.filter.components.UrlStateStorage');
/**
 * Class ProductFilterBehavior
 * @property Filter $filter
 * @property ProductController $owner
 */
class ProductFilterBehavior extends SBehavior
{
  const FILTER_COLOR = 'color';

  /**
   * @var Filter
   */
  private $filter;

  /**
   * @param bool $autoSetFilter
   * @param null $filterKey
   *
   * @return Filter
   */
  public function getFilter($autoSetFilter = true, $filterKey = null)
  {
    if( is_null($this->filter) && $autoSetFilter )
      $this->setFilter($filterKey);

    return $this->filter;
  }

  public function setFilter($filterKey = null)
  {
    $this->filter = Yii::app()->filter->createFilter($filterKey);
  }

  public function setTagFilters($filterKey = 'tag')
  {
    $facetDao = new DaoFacet();
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->addInCondition('parameter', ['amount_main', 'section_id', 'country_id', 'volume_id', 'year_id']);
    $criteria->order = 'position';

    $elementDataList = $facetDao->getParametersByCriteria($criteria);
    $this->filter = Yii::app()->filter->createFilterForElementDataList($filterKey, $elementDataList);
  }
}