<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FacetOfferIterator extends FacetParameterIterator
{
  protected $parameterTable = '{{product_offer_param}}';

  protected $productOfferTable = '{{product_offer}}';

  protected function getCriteria($parameterList, $productIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 't.id, t.param_id, t.offer_id, t.variant_id, t.value, v.name, o.product_id';
    $criteria->join = 'JOIN '.Yii::app()->db->schema->quoteTableName($this->productOfferTable).' AS o ON o.id = t.offer_id';
    $criteria->join .= ' LEFT OUTER JOIN '.Yii::app()->db->schema->quoteTableName($this->parameterVariantTable).' AS v ON v.id = t.variant_id';
    $criteria->addInCondition('t.param_id', $parameterList);
    $criteria->compare('dump', 1);

    if( !is_null($productIdList) )
      $criteria->addInCondition('o.product_id', $productIdList);

    return $criteria;
  }
}