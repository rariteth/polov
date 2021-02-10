<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\iterator;

use argilla\elasticSearch\common\components\ESHelper;
use YiiElasticSearch\Document;
use Yii, CDbCriteria, ProductSqlIterator, DaoAssignment, DaoParameter;
use Arr;

Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.share.components.dao.DaoAssignment');
Yii::import('frontend.share.components.dao.DaoParameter');

class ProductDocumentIterator extends ProductSqlIterator implements DocumentIteratorInterface
{
  /**
   * @var array Своиство для хранени данных выбранны через обработчики события onFetchData
   */
  public $customData = [];

  protected $assignments;

  protected $parameters;

  private $type;

  private $index;

  protected $fields;

  protected $parametersFields;

  protected $productsFields;

  protected $assignmentFields;

  /**
   * @var DaoAssignment
   */
  protected $daoAssignment;

  /**
   * @var DaoParameter
   */
  protected $daoParameter;

  public function setDocumentFields($fields)
  {
    $this->fields = $fields;
    $this->parametersFields = [];
    $this->productsFields = [];
    $this->assignmentFields = [];
    foreach($this->fields as $field)
    {
      if( $field['field_type'] === "assignment" )
         $this->assignmentFields[$field['parameter']] = $field['parameter'];

      if( $field['field_type'] === "product" )
        $this->productsFields[$field['parameter']] = $field['parameter'];

      if( $field['field_type'] === "parameter" )
        $this->parametersFields[$field['parameter']] = $field['parameter'];
    }
  }

  public function current()
  {
    $product = parent::current();
    // Прокидываем данные в $product, для доступа к ним в eval_code
    $product['customData'] = Arr::get(Arr::get($this->customData, 'availableCityIdList', []), $product['id'], []);


    if( !$this->availableByAssignment($product) )
      return null;

    $document = new Document();
    $document->setId(intval($product['id']));
    $document->setType($this->type);
    $document->setIndex($this->index);
    $document->setSource($this->getSource($product));

    return $document;
  }

  /**
   * @param mixed $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }

  /**
   * @param mixed $index
   */
  public function setIndex($index)
  {
    $this->index = $index;
  }

  /**
   * @throws \Exception
   */
  public function afterFetchData()
  {
    $assignmentCriteria = new CDbCriteria();
    $assignmentCriteria->addInCondition('product_id', $this->getKeys());
    $assignmentCriteria->compare('visible', 1);
    $this->assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw($assignmentCriteria), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $parameters = $this->daoParameter->getParametersByAttributes(['product_id' => $this->getKeys(), 'param_id' => $this->parametersFields]);

    foreach($parameters as $parameter)
    {
      $value = is_null($parameter['variant_id']) ? $parameter['value'] : $parameter['variant_id'];
      $this->parameters[$parameter['product_id']][$parameter['param_id']][$value] = $value;
    }
  }

  public function clearCache()
  {
    $this->assignments = [];
    $this->parameters = [];
    $this->customData = [];
  }

  public function count(): int
  {
    return $this->totalItemCount;
  }

  /**
   * Проверяем есть ли хоть один влюченный assignment
   * @param $product
   *
   * @return bool
   */
  protected function availableByAssignment($product)
  {
    $assignments = Arr::get($this->assignments, $product['id'], []);

    foreach($assignments as $assignment)
    {
      if( $assignment['visible'] == 1)
        return true;
    }

    return false;
  }

  protected function getSource($product)
  {
    $source = [];
    $assignments = Arr::get($this->assignments, $product['id'], []);
    $preparedAssignments = [];

    foreach($assignments as $assignmentList)
    {
      foreach($assignmentList as $key => $value)
      {
        if( in_array($key, ['id', 'product_id']) )
          continue;

        $value = intval($value);

        if( !isset($preparedAssignments[$key]) )
        {
          $preparedAssignments[$key] = $value;
        }
        else if( !is_array($preparedAssignments[$key]) )
        {
          if( $preparedAssignments[$key] !== $value )
          {
            $preparedAssignments[$key] = [$preparedAssignments[$key], $value];
          }
        }
        else if( array_search($value, $preparedAssignments[$key]) === false )
        {
          $preparedAssignments[$key][] = $value;
        }
      }
    }

    foreach($preparedAssignments as $key => $value)
    {
      $source['assignment.'.$key] = $value;
    }

    foreach($this->fields as $field)
    {
      $this->setSourceElement($source, $field, $product);
    }

    return $source;
  }

  protected function setSourceElement(&$source, $fieldData, $product)
  {
    if( $fieldData['field_type'] === "product" )
    {
      $value = Arr::get($product, $fieldData['parameter']);
      $source[$fieldData['parameter']] = $this->formatValue($value, $fieldData['data_type'], $fieldData, $product);
    }
    else if( $fieldData['field_type'] === "parameter" )
    {
      $parameters = Arr::get($this->parameters, $product['id'], []);
      if( $parameter = Arr::get($parameters, $fieldData['parameter']) )
      {
        if( count($parameter) > 1 )
        {
          foreach($parameter as $value)
          {
            $source[$fieldData['parameter']][] = $this->formatValue($value, $fieldData['data_type'], $fieldData, $product);
          }
        }
        else
        {
          $source[$fieldData['parameter']] = $this->formatValue(Arr::reset($parameter), $fieldData['data_type'], $fieldData, $product);
        }
      }
      else
      {
        if( !empty($fieldData['eval_code']) )
          $source[$fieldData['parameter']] = $this->formatValue("", $fieldData['data_type'], $fieldData, $product);
      }

    }
    else if( $fieldData['field_type'] === "assignment" )
    {
      $value = Arr::get($source, 'assignment.'.$fieldData['parameter']);
      $source[$fieldData['parameter']] = $this->formatValue($value, $fieldData['data_type'], $fieldData, $product);
    }

    if( isset($fieldData['empty_missing']) && $fieldData['empty_missing'] && empty($source[$fieldData['parameter']]) )
      unset($source[$fieldData['parameter']]);
  }

  protected function formatValue($value, $type, $fieldData = null, $product = [], $blockRecursiveCallThroughEvalCode = false)
  {
    if( !empty($fieldData['eval_code']) && !$blockRecursiveCallThroughEvalCode )
    {
      try
      {
        if( $fieldData['data_type'] == "string" )
        {
          $evalValue = '"'.strtr($value, ['"' => '\"']) .'"';
        }
        else
        {
          $evalValue = $value === "" ? "null" : $value;
        }

        $value = ESHelper::evalExpression($fieldData['eval_code'], ['value' => $evalValue, 'product' => $product]);
      }
      catch(\ParseError $e)
      {
        restore_error_handler();
        $value = null;
      }
      catch(\Error $e)
      {
        restore_error_handler();
        $value = null;
      }
      catch(\Exception $e)
      {
        restore_error_handler();
        $value = null;
      }
    }

    if( is_array($value) )
    {
      $formatValue = [];
      foreach($value as $valueItem)
      {
        $formatValue[] = $this->formatValue($valueItem, $type, $fieldData, $product, !empty($fieldData['eval_code']) ? true : false);
      }

      return $formatValue;
    }

    if( $type === "float" )
    {
      $formatValue = floatval($value);
    }
    else if( $type === "integer" )
    {
      $formatValue = intval($value);
    }
    else if( $type === "string" )
    {
      $formatValue = strval($value);
    }
    else
    {
      $formatValue = intval($value);
    }

    return $formatValue;
  }

  protected function init()
  {
    $this->daoAssignment = new DaoAssignment();
    $this->daoParameter = new DaoParameter();
  }
}
