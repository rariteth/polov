<?php

namespace argilla\elasticSearch\section;

use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use argilla\elasticSearch\common\components\ESHelper;
use CDbConnection;
use SqlIterator;
use YiiElasticSearch\Document;
use Yii, CDbCriteria;
use Arr;

Yii::import('frontend.share.components.SqlIterator');
Yii::import('frontend.share.components.dao.DaoAssignment');
Yii::import('frontend.share.components.dao.DaoParameter');

class SectionDocumentIterator extends SqlIterator implements DocumentIteratorInterface
{
  private $type;

  private $index;

  protected $model;

  protected $table;

  protected $fields;

  public function __construct(CDbCriteria $criteria, $table, $chunkSize, CDbConnection $dbConnection = null)
  {
    $this->table = $table;
    parent::__construct($criteria, $table, $chunkSize, $dbConnection);
  }

  public function setDocumentFields($fields)
  {
    $this->fields = $fields;
  }

  public function current()
  {
    $item = parent::current();

    $document = new Document();
    $document->setSource($this->getSource($item));
    //$document->setId(intval($item['id']));
    $document->setType($this->type);
    $document->setIndex($this->index);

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
  }

  public function clearCache()
  {
  }

  public function count(): int
  {
    return $this->totalItemCount;
  }

  public function setModel($model)
  {
    $this->model = $model;
  }

  protected function getSource($item)
  {
    $source = [
      'name_strictly' => $item['name'],
      'name' => $item['name'],
      'all' => '',
      'all_extended' => '',
      'all_ngram' => '',
      'all_part' => '',
      'content' => '',
      'keywords' => []
    ];

    //$item['notice'].' '.$item['content']

    $source['table'] = $this->table;
    $source['id'] = $item['id'];
    if( $this->model )
      $source['model'] = $this->model;

    foreach($this->fields as $field)
    {
      $this->setSourceElement($source, $field, $item);
    }
    $source['all_extended'] = $source['all'];
    $source['all_ngram'] = $source['all'];
    $source['all_part'] = $source['all'];

    return $source;
  }

  protected function setSourceElement(&$source, $fieldData, $item)
  {
    if( !isset($item[$fieldData['parameter']]) )
      return;

    $value = Arr::get($item, $fieldData['parameter']);
    $source[$fieldData['parameter']] = $this->formatValue($value, $fieldData['data_type'], $fieldData, $item);

    if( $value && (!isset($fieldData['no_search']) || $fieldData['no_search']) )
    {
      $source['all'] .= ' '.$value;
      $source['keywords'][] = $value;
    }

    if( isset($fieldData['empty_missing']) && $fieldData['empty_missing'] && empty($source[$fieldData['parameter']]) )
      unset($source[$fieldData['parameter']]);
  }

  protected function formatValue($value, $type, $fieldData = null, $product = [])
  {
    if( !empty($fieldData['eval_code']) )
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
      catch(\CException $e)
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
        $formatValue[] = $this->formatValue($valueItem, $type, $fieldData, $product);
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
      $formatValue = strip_tags(strval($value));
    }
    else
    {
      $formatValue = intval($value);
    }

    return $formatValue;
  }

  protected function init()
  {
  }
}