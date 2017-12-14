<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

use Yii, SimilarItem, Product, DaoParameter, CDbCriteria, PriceHelper, Arr, Utils;

Yii::import('backend.modules.product.modules.elastic.models.Similar');
Yii::import('backend.modules.product.modules.elastic.models.SimilarItem');
Yii::import('frontend.share.components.dao.DaoParameter');
Yii::import('frontend.share.helper.Utils');

class ElasticSearchSimilarProduct
{
  public $index = 'similar';

  private $usedFields;

  public function getSimilarForProduct(Product $product, $similarId)
  {
    $elastic = new ElasticSearchProduct();
    $elastic->index = $this->index;

    $query = [];
    $query['bool']['must_not'][] = ['term' => ['_id' => $product->id]];

    $this->fillQuery($query, $similarId, $product);

    if( !Arr::get($this->usedFields, 'dump') )
      $this->setMust($query, 'dump', ['1', '2']);

    $productIdList = $elastic->getSimilar($query);

    return $productIdList;
  }

  public function getAllSimilarAttributes()
  {
    $attributes = [];

    foreach(SimilarItem::model()->findAll() as $item)
    {
      $attributes[$item['parameter']] = [
        'field_type' => $item['field_type'],
        'data_type' => $item['data_type'],
        'parameter' => $item['parameter'],
        'eval_code' => $item['eval_code']
      ];
    }

    $attributes['dump'] = [
      'field_type' => 'product',
      'data_type' => 'integer',
      'parameter' => 'dump'
    ];

    return $attributes;
  }

  public function setCondition(&$query, $key, $value, $boost = 1, $conditionType)
  {
    $this->usedFields[$key] = $key;

    if( $conditionType == "must" )
      $this->setMust($query, $key, $value);
    else
      $this->setShould($query, $key, $value, $boost);
  }

  /**
   * @param $query
   * @param $similarGroupId
   * @param Product $product
   *
   * @return string
   */
  private function fillQuery(&$query, $similarGroupId, Product $product)
  {
    $similarAttributes = SimilarItem::model()->findAllByAttributes(['parent' => $similarGroupId]);

    $parameterIdList = [];
    foreach($similarAttributes as $item)
    {
      if( $item['field_type'] == 'parameter' )
      {
        $parameterIdList[$item['parameter']] = $item['parameter'];
      }
    }

    $daoParameter = new DaoParameter();
    $criteria = new CDbCriteria();
    $criteria->addInCondition('param_id', $parameterIdList);
    $criteria->compare('product_id', $product->id);

    $variantList = [];
    foreach($daoParameter->getParametersByCriteria($criteria) as $item)
    {
      $variantList[$item['param_id']][] = $item['variant_id'];
    }

    foreach($similarAttributes as $item)
    {
      $conditionType = $item['condition_type'];
      $field = $item['parameter'];
      $boost = floatval($item['boost']);

      $replacingValue = $item['value'];
      if( Utils::isJson($replacingValue) )
      {
        $valueList = [];
        foreach(json_decode($replacingValue, true) as $jsonItem)
        {
          $valueList[] = $jsonItem['value'];
        }

        if( $item['value_type'] === "AND" )
        {
          foreach($valueList as $value)
          {
            $this->fillQueryItem($query, $item, $product, $value, $boost, $conditionType, $field);
          }
        }
        else if( $item['value_type'] === "OR" )
        {
          $this->fillQueryItem($query, $item, $product, $valueList, $boost, $conditionType, $field);
        }
      }
      else
      {
        $this->fillQueryItem($query, $item, $product, $replacingValue, $boost, $conditionType, $field);
      }
    }
  }

  private function fillQueryItem(&$query, $item, Product $product, $replacingValue, $boost, $conditionType, $field)
  {
    switch($item['field_type'])
    {
      case 'assignment':
        if( isset($product->assignment) )
        {
          $value = $this->isNotEmptyValue($replacingValue) ? $replacingValue : $product->assignment->{$field};
          $this->setCondition($query, $field, $value, $boost, $conditionType);
        }
        break;

      case 'product':
        if( isset($product->{$field}) )
        {
          if( $field == 'price' )
          {
            $price = $product->getPrice();
            $percent = PriceHelper::calcPercent($price, 15);
            $this->setRange($query, $field, intval($price - $percent), intval($price + $percent), $boost);
          }
          else
          {
            $value = $this->isNotEmptyValue($replacingValue) ? $replacingValue : $product->{$field};
            $this->setCondition($query, $field, $value, $boost, $conditionType);
          }
        }
        break;

      case 'parameter':
        if( isset($variantList[$field]) )
        {
          foreach($variantList[$field] as $value)
          {
            $value = $this->isNotEmptyValue($replacingValue) ? $replacingValue : $value;
            $this->setCondition($query, $field, $value, $boost, $conditionType);
          }
        }
        break;
    }
  }

  private function isNotEmptyValue($value)
  {
    if( $value === '' )
      return false;

    return true;
  }

  private function setMust(&$query, $field, $value)
  {
    if( is_array($value) )
    {
      $query['bool']['must'][] = ['terms' => [$field => $value]];
    }
    else
    {
      $query['bool']['must'][] = ['term' => [$field => $value]];
    }
  }

  private function setRange(&$query, $key, $valueFrom, $valueTo, $boost = 1)
  {
    $query['bool']['should'][]['constant_score'] = [
      'query' => ['range' => [$key => ['gte' => $valueFrom, 'lte' => $valueTo]]],
      'boost' => $boost
    ];
  }

  private function setShould(&$query, $key, $value, $boost = 1)
  {
    if( is_array($value) )
    {
      foreach($value as $val)
      {
        if( empty($val) )
          continue;

        $query['bool']['should'][]['constant_score'] = [
          'boost' => $boost,
          'query' => ['match' => [$key => $val]]
        ];
      }
    }
    else
    {
      if( empty($value) )
        return;

      $query['bool']['should'][]['constant_score'] = [
        'boost' => $boost,
        'query' => ['match' => [$key => $value]]
      ];
    }
  }
}