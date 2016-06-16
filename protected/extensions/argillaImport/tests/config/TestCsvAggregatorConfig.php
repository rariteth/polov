<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TestCsvAggregatorConfig extends CsvAggregatorConfig
{
  public $productAttributes = array(
    'id' => 'a',
    'name' => 'f',
    'articul' => 'i',
    'url' => array('h', 'url'), // по названию
    'notice' => 'g',
    'price' => array('j', 'price'),
    'price_old' => array('k', 'price'),
    //'content' => array('s', 'callback' => function($value, $data) { return nl2br($value);}),
    'visible' => array('l', 'defaultValue' => 1),
    //'dump' => array('p', 'value' => 0),
    'sync_id' => 'b',
  );

  public $assignmentAttributes = array(
    //'partition_id' => 'level_0',
    'section_id' => 'c',
    'type_id' => 'd',
    //'collection_id' => '',
    'category_id' => 'e',
    //'year_id' => 'year',
  );
}