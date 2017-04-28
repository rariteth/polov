<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.product.components.facet.*');

class ExtFacetPropertyIterator extends FacetPropertyIterator
{
  public function __construct(array $propertyList, $chunkSize, array $productIdList = null)
  {
    $propertyList[] = 'price_old';
    parent::__construct($propertyList, $chunkSize, $productIdList);
  }

  protected function prepareValue($value, $property)
  {
    if( $property == 'price_old' )
    {
      $value = $value == '0.00' ? null : 1;
    }

    /*    if( $property == 'dump'  )
        {
          $value = $value == 1 ? [1, 'all'] : [0, 'all'];
        }*/

    return $value;
  }
}