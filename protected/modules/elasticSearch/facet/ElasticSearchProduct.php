<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\facet;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\yiiElasticSearchExtended\Connection;
use argilla\elasticSearch\common\components\yiiElasticSearchExtended\ResultSet;
use argilla\elasticSearch\common\components\terms\TermBuilder;
use argilla\filter\components\FilterState;

use Yii, DaoFacet, Arr, CHtml;

class ElasticSearchProduct
{
  private $index = 'facet';

  private $type = 'product';

  /**
   * @var Connection
   */
  protected $client;

  /**
   * @var DaoFacet
   */
  private $daoFacet;

  public function __construct()
  {
    $this->client = Yii::app()->esConnection ?? new Connection();
    $this->client->enableProfiling = YII_DEBUG;
    $this->daoFacet = new DaoFacet();
  }

  public function getAmounts($criteria, FilterState $state, $offset = 0, $size = 100000)
  {
    $facetList = $this->daoFacet->getParametersByAttributes(['visible' => 1]);
    $filterTypeList = CHtml::listData($facetList, 'parameter', 'filter_type');
    
    $searchBuilder = new ElasticQueryBuilder($this->getIndex(), $this->type);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQueryFromDbCriteria($criteria);
    $searchBuilder->buildSortingFromDbCriteria($criteria);

    $stateArray = $state->toArray();
    $searchBuilder->setTermBuilder(new TermBuilder($filterTypeList));
    $searchBuilder->buildPostFilter($stateArray);
    $searchBuilder->buildAggregations($stateArray, $facetList);

    $result = $this->client->search($searchBuilder->build());
    $amounts = $this->extractAmounts($result, $filterTypeList);
    $productIdList = $this->extractProductIdList($result);

    return [$amounts, $productIdList, $result->getTotal()];
  }

  public function getSimilar($query)
  {
    $searchBuilder = new ElasticQueryBuilder($this->getIndex(), $this->type);
    $searchBuilder->buildSize(30);
    $searchBuilder->buildQuery($query);

    $result = $this->client->search($searchBuilder->build());
    $productIdList = $this->extractProductIdList($result);

    return $productIdList;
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

  public function simpleSearch($query, $offset = 0, $size = 100)
  {
    //Поиск прямого вхождения
    $searchQuery = [
      'simple_query_string' => [
        'query' => $query,
        'fields' => [
          'keywords',
          //'all',
        ],
        'default_operator' => 'and'
      ]
    ];

    return $this->doSearch($searchQuery, $offset, $size);
  }

  public function fuzzySearch($query, $fuzzy = 'auto', $offset = 0, $size = 100)
  {
    $searchQuery = [
      'match' => [
        'all' => [
          'query' => $query,
          'fuzziness' => $fuzzy, // 0, 1, 2
          'operator' => 'and'
        ]
      ]
    ];

    return $this->doSearch($searchQuery, $offset, $size);
  }

  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  protected function doSearch($searchQuery, $offset = 0, $size = 100)
  {
    $searchBuilder = new ElasticQueryBuilder($this->getIndex(), $this->type);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQuery($searchQuery);

    $result = $this->client->search($searchBuilder->build());
    $productIdList = $this->extractProductIdList($result);

    return $productIdList;
  }

  protected function extractAmounts(ResultSet $result, $filterTypeList)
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

  protected function extractProductIdList(ResultSet $result)
  {
    $idList = [];
    foreach($result->getResults() as $item)
    {
      $idList[] = $item->getId();
    }

    return $idList;
  }

  protected function getIndex()
  {
    return ESHelper::getIndexPrefix().$this->index;
  }
}
