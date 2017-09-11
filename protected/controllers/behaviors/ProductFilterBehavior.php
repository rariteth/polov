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
   * @param null $filerKey
   *
   * @return Filter
   */
  public function getFilter($autoSetFilter = true, $filerKey = null)
  {
    if( is_null($this->filter) && $autoSetFilter )
      $this->setFilter($filerKey);

    return $this->filter;
  }

  public function setFilter($filerKey = null)
  {
    $this->filter = Yii::app()->filter->createFilter($filerKey);
  }
}