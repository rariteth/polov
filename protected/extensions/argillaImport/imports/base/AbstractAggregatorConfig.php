<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregatorConfig
{
  /**
   * @var integer|null $collectItemBufferSize чилсо строк обработанных перед записью, если null то сначало все собирается, потом пишется
   */
  public $collectItemBufferSize = 100;

  public $groupByColumn;

  public $useModification = true;

  /**
   * @var array $product
   * пример:
   * ImportHelper::convertColumnIndexes(array(
   *  'content' => 's',
   *  'test' => array('t', 'defaultValue' => 1),
   *  'price' => array('o', 'value' => 5000),
   *  'visible' => array('q', 'value' => 1),
   *  'dump' => array('p', 'callback' => function($value, $data) { return preg_match('/^A/', $data[10]) ? 1 : 0; }),
   * ));
   */
  public $product = array(
    'name' => '',
    'articul' => '',
    'price' => '',
    'url' => '',
    'notice' => '',
    'content' => '',
    'visible' => '',
    'dump' => '',
  );

  public $assignment = array(
    'section_id' => '',
    'type_id' => '',
    'category_id' => '',
    'collection_id' => ''
  );

  /**
   * @var string $parameterVariantsDelimiter разделитель вариантов параметров(для типов с множественными привязками, например checkbox)
   */
  public $parameterVariantsDelimiter = ',';

  /**
   * @var string $assignmentDelimiter разделитель для множественных привязок к assignment
   */
  public $assignmentDelimiter = ',';

  /**
   * @var array
   */
  public $parameter = array();

  /**
   * @var array $parameterCommon общие параметры, также доэны быть указанны в $parameter
   */
  public $parameterCommon = array();

  public $basketParameter = array();

  public $defaultParameterType = 'checkbox';

  public $defaultBasketParameterKey = 'basket';

  public abstract function createProductAggregate();
  public abstract function createAssignmentAggregate();
  public abstract function createParameterAggregate();

  public function getProductAttributes()
  {
    return $this->product;
  }

  public function getParameterAttributes()
  {
    return $this->parameter;
  }

  public function getAssignmentAttributes()
  {
    return $this->assignment;
  }
}