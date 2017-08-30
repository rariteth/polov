<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use YiiElasticSearch\Document;
use Yii, CDbCriteria, ProductSqlIterator, DaoAssignment, DaoParameter;
use Arr;

Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.share.components.dao.DaoAssignment');
Yii::import('frontend.share.components.dao.DaoParameter');

class ProductDocumentIterator extends ProductSqlIterator
{
  protected $assignments;

  protected $parameters;

  private $type;

  private $index;

  private $fields;

  private $parametersFields;

  private $productsFields;

  /**
   * @var DaoAssignment
   */
  private $daoAssignment;

  /**
   * @var DaoParameter
   */
  private $daoParameter;

  public function setDocumentFields($fields)
  {
    $this->fields = $fields;
    $this->parametersFields = [];
    $this->productsFields = [];
    foreach($this->fields as $field)
    {
      if( $field['field_type'] === "assignment" )
        continue;

      if( $field['field_type'] === "product" )
        $this->productsFields[$field['parameter']] = $field['parameter'];

      if( $field['field_type'] === "parameter" )
        $this->parametersFields[$field['parameter']] = $field['parameter'];
    }

  }

  public function current()
  {
    $product = parent::current();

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

  public function afterFetchData()
  {
    $assignmentCriteria = new CDbCriteria();
    $assignmentCriteria->addInCondition('product_id', $this->getKeys());
    $assignmentCriteria->compare('visible', 1);
    $this->assignments = Arr::indexBy($this->daoAssignment->getAssignmentsRaw($assignmentCriteria), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $parameters = $this->daoParameter->getParametersByAttributes(['product_id' => $this->getKeys(), 'param_id' => $this->parametersFields]);

    foreach($parameters as $parameter)
    {
      $this->parameters[$parameter['product_id']][$parameter['param_id']][$parameter['variant_id']] = $parameter['variant_id'];
    }
  }

  public function clearCache()
  {
    $this->assignments = [];
    $this->parameters = [];
  }

  protected function getSource($product)
  {
    $source = [];
    $assignments = Arr::get($this->assignments, $product['id']);

    foreach($assignments as $assignmentList)
    {
      if( Arr::isNested($assignmentList) )
      {
        $e = 4;
        // Обработать ситуацию если есть множественная привязка assignment
      }

      foreach($assignmentList as $key => $value)
      {
        if( in_array($key, ['id', 'product_id']) )
          continue;

        $source['assignment.'.$key] = intval($value);
      }
    }

    foreach($this->fields as $field)
    {
      //$source['product.'.$key]
      $this->setSourceElement($source, $field, $product);
    }

    return $source;
/*    $preparedItems = Arr::indexBy($items, 'param_id');

    $source = [];
    foreach($preparedItems as $item)
    {

      if( Arr::isNested($item) )
      {
        foreach($item as $value)
        {
          $source[$value['param_id']][] = intval($value['value']);
        }
      }
      else
      {
        // to-do: Преобразовывать к соответстующему типу
        $source[$item['param_id']] = intval($item['value']);
      }
    } */
  }

  protected function setSourceElement(&$source, $fieldData, $product)
  {
    if( $fieldData['field_type'] === "product" )
    {
      $value = Arr::get($product, $fieldData['parameter']);
    }
    else if( $fieldData['field_type'] === "parameter" )
    {
      $parameters = Arr::get($this->parameters, $product['id'], []);
      $groupedParameters = Arr::indexBy($parameters, $fieldData['parameter']);

      $e = 4;
    }
    else if( $fieldData['field_type'] === "assignment" )
    {
      $value = Arr::get($source, 'assignment.'.$fieldData['parameter']);
    }

    $value = $this->formatValue($value, $fieldData['data_type']);

    $source[$fieldData['parameter']] = $value;
  }

  protected function formatValue($value, $type)
  {
    if( is_array($value) )
    {
      $formatValue = [];
      foreach($value as $valueItem)
      {
        $formatValue[] = $this->formatValue($valueItem, $type);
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