<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search;

use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use argilla\elasticSearch\common\iterator\ProductDocumentIterator;
use Yii, Arr, AssignmentHelper, DaoCommon;

Yii::import('frontend.share.helpers.AssignmentHelper');
Yii::import('frontend.share.components.dao.DaoCommon');

class SearchDocumentIterator extends ProductDocumentIterator implements DocumentIteratorInterface
{
  protected $structureData;

  protected $variantData;

  protected $parameterNameData;

  protected $referenceProductData;

  protected function getSource($product)
  {
    $source = [
      'name_strictly' => $product['name'],
      'name' => $product['name'],
      'all' => '',
      'all_extended' => '',
      'all_ngram' => '',
      'all_part' => '',
      'content' => $product['notice'].' '.$product['content'],
      'keywords' => []
    ];

    $this->setAssignmentData($source, $product);
    $this->setProductData($source, $product);
    $this->setParameterData($source, $product);

    $source['all_extended'] = $source['all'];
    $source['all_ngram'] = $source['all'];
    $source['all_part'] = $source['all'];

    return $source;
  }

  public function count(): int
  {
    return $this->totalItemCount;
  }

  protected function setAssignmentData(&$source, $product)
  {
    $assignments = Arr::get($this->assignments, $product['id'], []);

    $structureNames = [];
    foreach($assignments as $assignmentList)
    {
      foreach($assignmentList as $key => $value)
      {
        if( array_search($key, $this->assignmentFields) === false )
          continue;

        if( isset($this->structureData[$key][$value]['name']) )
          $structureNames[$key] = $this->structureData[$key][$value]['name'];
      }
    }

    foreach($this->assignmentFields as $field)
    {
      $value = Arr::get($structureNames, $field);

      if( !empty($value) )
      {
        $source['all'] .= ' '.$value;
        $source['keywords'][] = $value;
      }

      foreach(Arr::get($this->assignments, $product['id'], []) as $assignment)
      {
        $source['assignment.visible'] = $assignment['visible'];
        //todo: доделать для множественныех привязок
      }
    }

    // Индексируем assignment.visible всегда, пото му что исползуктся в критерии поиска
    if( !isset($source['assignment.visible']) )
    {
      $assignmentVisible = 0;
      foreach($assignments as $assignment)
      {
        if( $assignment['visible'] )
        {
          $assignmentVisible = $assignment['visible'];
          break;
        }
      }
      $source['assignment.visible'] = $assignmentVisible;
    }
  }

  protected function setProductData(&$source, $product)
  {
    foreach($this->productsFields as $field)
    {
      $fieldData = $this->findField($field);
      if( isset($fieldData['no_search']) && $fieldData['no_search'] )
        continue;

      $value = Arr::get($product, $field);

      if( isset($this->referenceProductData[$field][$value]) )
      {
        $value = Arr::get($this->referenceProductData[$field][$value], 'name');
      }

      if( !empty($value) )
      {
        $source['parameter'][] = $value;
        $source['all'] .= ' '.$value;
        $source['keywords'][] = $value;
      }
    }
  }

  protected function findField($field)
  {
    $array = array_filter($this->fields, function ($item) use($field) {
      return $field == $item['parameter'];
    });

  return reset($array);

  }

  protected function setParameterData(&$source, $product)
  {
    $parameters = Arr::get($this->parameters, $product['id'], []);

    foreach($this->parametersFields as $field)
    {
      if( $parameter = Arr::get($parameters, $field) )
      {
        if( count($parameter) > 1 )
        {
          $parameterName = $this->parameterNameData[$field]['name'];
          foreach($parameter as $value)
          {
            $variantName = $this->variantData[$field][$value];

            if( !empty($variantName) )
              $source['parameter'][] = $parameterName.' '.$variantName;
          }

          if( !empty($source['parameter']) )
          {
            $source['all'] .= ' '.$parameterName;
            $source['keywords'][] = $parameterName;

            foreach($parameter as $value)
            {
              $variantName = $this->variantData[$field][$value];

              if( !empty($variantName) )
              {
                $source['all'] .= ' '.$variantName;
                $source['keywords'][] = $variantName;
              }
            }
          }
        }
        else
        {
          $parameterName = $this->parameterNameData[$field]['name'];
          $value = Arr::reset($parameter);
          $variantName = Arr::get(Arr::get($this->variantData, $field, []), $value);

          if( !empty($variantName) )
          {
            $source['parameter'][] = $parameterName.' '.$variantName;
            $source['all'] .= ' '.$parameterName.' '.$variantName;
            $source['keywords'][] = $parameterName;
            $source['keywords'][] = $variantName;
          }
        }
      }
    }
  }

  protected function setSourceElement(&$source, $fieldData, $product)
  {
    if( $fieldData['field_type'] === "product" )
    {
      $value = Arr::get($product, $fieldData['parameter']);
      $source[$fieldData['parameter']] = $this->formatValue($value, $fieldData['data_type'], $fieldData);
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
            $source[$fieldData['parameter']][] = $this->formatValue($value, $fieldData['data_type'], $fieldData);
          }
        }
        else
        {
          $source[$fieldData['parameter']] = $this->formatValue(Arr::reset($parameter), $fieldData['data_type'], $fieldData);
        }
      }
    }
    else if( $fieldData['field_type'] === "assignment" )
    {
      $value = Arr::get($source, 'assignment.'.$fieldData['parameter']);
      $source[$fieldData['parameter']] = $this->formatValue($value, $fieldData['data_type'], $fieldData);
    }

    if( $fieldData['empty_missing'] && empty($source[$fieldData['parameter']]) )
      unset($source[$fieldData['parameter']]);
  }

  public function afterFetchData()
  {
    parent::afterFetchData();

    if( is_null($this->structureData) )
    {
      foreach($this->assignmentFields as $field)
      {
        $table = AssignmentHelper::fieldToTableName($field);
        $this->structureData[$field] = Arr::indexBy($this->daoAssignment->getStructureElements($table, []), 'id');
      }
    }

    if( is_null($this->variantData) )
    {
      $variants = $this->daoParameter->getVariantsByAttributes(['param_id' => $this->parametersFields]);
      foreach($variants as $variant)
      {
        $this->variantData[$variant['param_id']][$variant['id']] = $variant['name'];
      }
    }

    if( is_null($this->parameterNameData) )
    {
      $this->parameterNameData = $this->daoParameter->getParametersNameByAttributes(['id' => $this->parametersFields], false, 'id');
    }

    if( is_null($this->referenceProductData) )
    {
      $this->referenceProductData = [];
      foreach($this->productsFields as $productField)
      {
        $table = '{{product_'.strtr($productField, ['_id' => '']).'}}';

        $daoCommon = new DaoCommon($table);
        if( $daoCommon->isTableExists() )
        {
          $this->referenceProductData[$productField] = Arr::indexBy($daoCommon->getAll(), 'id');
        }
      }
    }
  }
}