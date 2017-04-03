<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product
 */
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.share.components.dao.DaoAssignment');
/**
 * Class BFacetedParameter
 * @property integer $id
 * @property string $parameter
 * @method static BFacetedParameter model($class = __CLASS__)
 */
class BFacetedParameter extends SActiveRecord
{
  public function tableName()
  {
    return '{{faceted_parameter}}';
  }

  /**
   * @return array
   */
  public function getProperties()
  {
    return array_reduce($this->findAll(), function($result, $parameter) {
      if( $this->isPropertyValid($parameter->parameter) )
        $result[] = $parameter->parameter;
      return $result;
    }, []);
  }

  /**
   * @return array
   */
  public function getParameters()
  {
    return array_reduce($this->findAll(), function($result, $parameter) {
      if( is_numeric($parameter->parameter) )
        $result[] = $parameter->parameter;
      return $result;
    }, []);
  }

  /**
   * @param string $property
   *
   * @return bool
   */
  protected function isPropertyValid($property)
  {
    return in_array($property, CMap::mergeArray(
      array_keys(Yii::app()->db->schema->getTable(DaoProduct::PRODUCT_TABLE)->columns),
      array_keys(Yii::app()->db->schema->getTable(DaoAssignment::PRODUCT_ASSIGNMENT_TABLE)->columns)
    ));
  }
}