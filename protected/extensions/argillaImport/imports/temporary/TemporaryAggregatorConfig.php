<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TemporaryAggregatorConfig extends AbstractAggregatorConfig
{
  public $useModification = false;

  public $assignmentDelimiter = '@';

  public $parameterVariantsDelimiter = '@';

  public $product = array(
    'name' => 'name',
    'name_alternative' => 'full_name',
    'articul' => 'articul',
      //'price' => array('o', 'value' => 0),
    'url' => 'id', // по названию
    'notice' => 'notice',
      //'content' => array('s', 'callback' => function($value, $data) { return nl2br($value);}),
    'visible' => array('visible', 'defaultValue' => 1),
      //'dump' => array('p', 'value' => 0),
    'sync_id' => 'id',
    );

  //$aggregatorConfig->basketParameter = array(ImportHelper::lettersToNumber('n'));
  public $assignment = array(
    'section_id' => 'group_0',
    'type_id' => 'group_1',
    'collection_id' => 'group_2',
    'category_id' => 'brand',
    );

  /**
   * @return ProductAggregate
   */
  public function createProductAggregate()
  {
    return new ProductAggregate($this);
  }

  public function createAssignmentAggregate()
  {
    return new AssignmentAggregate($this);
  }

  public function createParameterAggregate()
  {
    return new TemporaryParameterAggregate($this);
  }
}