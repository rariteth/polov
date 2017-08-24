<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SqlIterator');

class ElasticSearchDocumentIterator extends SqlIterator
{
  protected $productTable = '{{product}}';

  protected $assignmentTable = '{{product_assignment}}';

  protected $propertyList;

  public function __construct(array $propertyList, $chunkSize, array $productIdList = null)
  {
    $this->propertyList = $propertyList;

    parent::__construct($this->getCriteria($productIdList), $this->productTable, $chunkSize);
  }

  public function current()
  {
    $row = parent::current();

    return $this->createDocument($row);
    //return $this->getAttributeList($row);
  }

  protected function createDocument($row)
  {
    $doc = new \YiiElasticSearch\Document();
    $doc->setIndex('product');
    $doc->setType('facet');
    $doc->setId(Arr::get($row, 'id'));

    $source = $this->getSource($row);
    $doc->setSource($source);

    return $doc;
  }

  protected function getSource($row)
  {
    $attributeList = [];

    foreach($this->propertyList as $property)
    {
      $this->fillAttributes($property, $row, $attributeList);
    }

    return $attributeList;
  }

  protected function fillAttributes($property, &$row, &$attributeList)
  {
    $value = $this->prepareValue($row[$property], $property);

    if( empty($value) && $value != 0 )
      return null;

    $attributeList[$property] = $value;
  }

  protected function prepareValue($value, $property)
  {
    return $value;
  }

  /**
   * @param $productIdList
   *
   * @return CDbCriteria
   */
  protected function getCriteria($productIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->select = CMap::mergeArray(array('t.id'), $this->propertyList);
    //$criteria->distinct = true;
    $criteria->join = 'JOIN '.Yii::app()->db->schema->quoteTableName($this->assignmentTable).' AS a ON a.product_id = t.id';
    $criteria->addCondition('t.parent IS NULL');

    if( !empty($productIdList) )
      $criteria->addInCondition('t.id', $productIdList);

    return $criteria;
  }
}