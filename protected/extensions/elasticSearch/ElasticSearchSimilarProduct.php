<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

use Yii, SimilarItem, Product, DaoParameter, CDbCriteria, PriceHelper;

Yii::import('backend.modules.product.modules.elastic.models.Similar');
Yii::import('backend.modules.product.modules.elastic.models.SimilarItem');
Yii::import('frontend.share.components.dao.DaoParameter');

class ElasticSearchSimilarProduct
{
  public function getSimilar()
  {
    $elastic = new ElasticSearchProduct();
    $productIdList = $elastic->getSimilar($this->getQuery());

    return $productIdList;
  }

  public function getSimilarForProduct(Product $product)
  {
    $elastic = new ElasticSearchProduct();

    $query = [];
    $this->setMust($query, 'assignment.section_id', $product->section->id);
    $this->setMust($query, 'dump', [1, 2]);

    $this->fillQuery($query, 1, $product);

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
        'parameter' => $item['parameter']
      ];
    }

    return $attributes;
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
    $criteria->addNotInCondition('param_id', $parameterIdList);
    $criteria->compare('product_id', $product->id);

    $variantList = [];
    foreach($daoParameter->getParametersByCriteria($criteria) as $item)
    {
      $variantList['param_id'][] = $item['variant_id'];
    }

    foreach($similarAttributes as $item)
    {
      $field = $item['parameter'];
      $boost = $item['boost'];
      switch($item['field_type'])
      {
        case 'assignment':
          if( isset($product->assignment) )
          {
            $this->setShould($query, $field, $product->assignment->{$field}, $boost);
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
              $this->setShould($query, $field, $product->{$field}, $boost);
            }
          }
          break;

        case 'parameter':
          if( isset($variantList[$field]) )
          {
            foreach($variantList[$field] as $value)
            {
              $this->setShould($query, $field, $value, $boost);
            }
          }
          break;
      }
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
        if( is_null($val) )
          continue;

        $query['bool']['should'][]['constant_score'] = [
          'boost' => $boost,
          'query' => ['match' => [$key => $val]]
        ];
      }
    }
    else
    {
      $query['bool']['should'][]['constant_score'] = [
        'boost' => $boost,
        'query' => ['match' => [$key => $value]]
      ];
    }
  }
}