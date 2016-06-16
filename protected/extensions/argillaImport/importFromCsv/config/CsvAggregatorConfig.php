<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvAggregatorConfig extends AggregatorConfig
{
  public $groupBy = 0;

  public $productAttributes = array(
    'name' => 'name',
    'name_full' => 'full_name',
    'articul' => 'articul',
    'url' => array('id', 'url'), // по названию
    'notice' => 'notice',
    'price' => array('price', 'price'),
    'price_old' => array('price_old', 'price'),
    //'content' => array('s', 'callback' => function($value, $data) { return nl2br($value);}),
    'visible' => array('visible', 'defaultValue' => 1),
    //'dump' => array('p', 'value' => 0),
    'sync_id' => 'id',
  );

  public $assignmentAttributes = array(
    'partition_id' => 'level_0',
    'section_id' => 'level_1',
    'type_id' => 'level_2',
    'collection_id' => 'level_3',
    'category_id' => 'brand',
    'year_id' => 'year',
  );

  private $productAttributesCache;

  private $assignmentAttributesCache;

/*  public function getProductAttributes()
  {
    if( !isset($this->productAttributesCache) )
    {
      $this->productAttributesCache = ImportHelper::convertColumnIndexes($this->productAttributes);
    }

    return $this->productAttributesCache;
  }

  public function getAssignmentAttributes()
  {
    if( !isset($this->assignmentAttributesCache) )
    {
      $this->assignmentAttributesCache = ImportHelper::convertColumnIndexes($this->assignmentAttributes);
    }

    return $this->assignmentAttributesCache;
  }*/
}