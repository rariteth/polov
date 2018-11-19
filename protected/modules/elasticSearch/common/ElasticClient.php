<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common;

use argilla\elasticSearch\common\components\yiiElasticSearchExtended\Connection;
use argilla\elasticSearch\common\components\yiiElasticSearchExtended\ResultSet;
use Yii;
use Arr;

class ElasticClient
{
 /**
   * @var Connection
   */
  private $connection;

  public function getConnection()
  {
    if( is_null($this->connection) )
    {
      $this->connection = Yii::app()->esConnection ?? new Connection();
      $this->connection->enableProfiling = YII_DEBUG;
    }

    return $this->connection;
  }

  public function search($query, $offset = 0, $size = 100)
  {
    if( !($productIdList = $this->simpleSearch($query, $offset, $size)) )
    {
      if( !($productIdList = $this->fuzzySearch($query, 1, $offset, $size)) )
      {
        $productIdList = $this->fuzzySearch($query, 2, $offset, $size);
      }
    }

    return $productIdList;
  }

  protected function extractFacet(ResultSet $result, $filterTypeList)
  {
    $amounts = [];

    foreach($result->getFacets() as $parameter => $item)
    {
      if( Arr::get($filterTypeList, $parameter) == 'slider' )
      {
        $amounts[$parameter] = [
          'amount' => $item['doc_count'],
          'min' => $item[$parameter]['min'],
          'max' => $item[$parameter]['max']
        ];
      }
      else
      {
        foreach($item[$parameter]['buckets'] as $key => $element)
        {
          if( Arr::get($filterTypeList, $parameter) == 'range' )
          {
            $amounts[$parameter][$key] = $element['doc_count'];
          }
          else
          {
            $amounts[$parameter][$element['key']] = $element['doc_count'];
          }
        }
      }
    }

    return $amounts;
  }

  protected function extractIdList(ResultSet $result)
  {
    $idList = [];
    foreach($result->getResults() as $item)
    {
      $idList[] = $item->getId();
    }

    return $idList;
  }
}