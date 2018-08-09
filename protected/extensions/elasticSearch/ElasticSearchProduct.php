<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

use argilla\elasticSearch\components\yiiElasticSearchExtended\Connection;
use argilla\elasticSearch\components\yiiElasticSearchExtended\ResultSet;
use argilla\elasticSearch\components\terms\MustCondition;
use argilla\elasticSearch\components\terms\TermBuilder;
use argilla\filter\components\FilterState;
use YiiElasticSearch\Search;

use Yii, DaoFacet, Arr, CDbCriteria, CHtml;

class ElasticSearchProduct
{
  private $index = 'facet';

  private $type = 'products';

  /**
   * @var Connection
   */
  protected $client;

  /**
   * @var DaoFacet
   */
  private $daoFacet;

  /**
   * @var
   */
  protected $termBuilder;

  public function __construct()
  {
    $this->client = Yii::app()->esConnection ?? new Connection();
    $this->daoFacet = new DaoFacet();
    $this->termBuilder = new TermBuilder();
  }

  public function getAmounts($criteria, FilterState $state, $offset = 0, $size = 100000)
  {
    $facetList = $this->daoFacet->getParametersByAttributes(['visible' => 1]);
    $filterTypeList = CHtml::listData($facetList, 'parameter', 'filter_type');
    $this->termBuilder->setFilterTypeList($filterTypeList);

    $search = new Search($this->getIndex(), $this->type);
    $search->size = $size;
    $search->from = $offset;
    $search->stored_fields = [];

    $stateArray = $state->toArray();
    $this->setQuery($search, $criteria);
    $this->setPostFilter($search, $stateArray);
    $this->setAggregations($search, $stateArray, $facetList);
    //$this->setSort($search, $criteria);

    $result = $this->client->search($search);
    $amounts = $this->extractAmounts($result, $filterTypeList);
    $productIdList = $this->extractProductIdList($result);

    return [$amounts, $productIdList, $result->getTotal()];
  }

  public function getSimilar($query)
  {
    $search = new Search($this->getIndex(), $this->type);
    $search->size = 30;
    $search->stored_fields = [];
    $search->query = $query;

    $result = $this->client->search($search);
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
    $search = new Search($this->getIndex(), $this->type);
    $search->size = $size;
    $search->from = $offset;
    //$search->stored_fields = [];
    $search->query = $searchQuery;

    $result = $this->client->search($search);
    $productIdList = $this->extractProductIdList($result);

    return $productIdList;
  }

  protected function setQuery($search, $criteria)
  {
    $condition = new MustCondition();
    $this->setConditionByCriteria($criteria, $condition);
    $search->query = $condition;
  }

  protected function setPostFilter($search, $stateArray)
  {
    if( !empty($stateArray) )
    {
      $search->post_filter = $this->termBuilder->buildMustConditionFromArray($stateArray);
    }
  }

  protected function setAggregations($search, $stateArray, $facetList)
  {
    $aggregations = [];
    foreach($facetList as $facet)
    {
      $filterStateArray = $stateArray;
      $field = $facet['parameter'];
      unset($filterStateArray[$field]);

      $this->setAggregationForField($aggregations, $facet);
      if( isset($aggregations[$field]) )
        $aggregations[$field]['filter'] = $this->termBuilder->buildMustConditionFromArray($filterStateArray);
    }

    $search->aggs = $aggregations;
  }

  protected function setAggregationForField(&$aggregations, $facet)
  {
    $field = $facet['parameter'];
    $filterType = $facet['filter_type'];

    switch($filterType)
    {
      case "range":
        $rangeData = json_decode($facet['filter_data'], true);

        if( empty($rangeData) )
          return;

        $ranges = [];
        foreach($rangeData as $item)
        {
          $item['to'] = intval($item['to']);
          $item['from'] = intval($item['from']);
          if( empty($item['from']) )
          {
            $item['key'] = $item['from'].'-'.($item['to'] - 1);
            unset($item['from']);
          }
          else if( empty($item['to']) )
          {
            $item['key'] = $item['from'].'-9999999';
            unset($item['to']);
          }
          else
          {
            $item['key'] = $item['from'].'-'.($item['to'] - 1);
          }
          $ranges[] = $item;
        }

        $aggregations[$field]['aggs'][$field]['range'] = [
          'field' => $field,
          'keyed' => true,
          'ranges' => $ranges
        ];
        break;

      case "slider":
        $aggregations[$field]['aggs'][$field]['stats'] = [
          'field' => $field,
        ];
        break;

      default:
        $aggregations[$field]['aggs'][$field]['terms'] = [
          'field' => $field,
          'Resize' => 10000
        ];
    }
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

  protected function setConditionByCriteria(CDbCriteria $criteria, MustCondition $condition)
  {
    preg_match('/\(\(\((.+)\) AND \(t.visible=.*\)\) AND \(t.parent IS NULL\)\) AND \(a.visible=.*\)/', $criteria->condition, $matches);

    $sql = strtr($matches[1], array("\n" => ' ', "\r" => '', '  ' => ' '));
    $sql = trim(preg_replace('/\s+2/', '', $sql));

    if( $data = preg_split('/(\sAND\s)|(\sOR\s)/i', $sql, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE) )
    {
      foreach($data as $item)
      {
        $item = strtr($item, [' ' => '']);
        if( preg_match('/^\((.*)\)$/', $item, $innerMatches) )
        {
          $item = $innerMatches[1];
        }

        if( preg_match('/(t.id)IN\((.+)\)/i', $item, $matches) )
        {
          $valueList = [];
          $paramList = explode(',', $matches[2]);
          foreach($paramList as $key)
          {
            $valueList[] = Arr::get($criteria->params, $key);
          }

          $condition->addTerms('_id', $valueList);
        }
        else if( preg_match('/([^\=\<\>\!]+)(\=|\>|\<|\<\=|\>\=|\<\>|\!\=)([^\=]+)/i', $item, $matches) )
        {
          list($all, $filed, $equalSign, $value) = $matches;

          $preparedField = strtr($filed, ['a.' => 'assignment.', 't.' => '']);

          if( $preparedField == 'id' )
            $preparedField = '_id';
          $condition->addByEqualSing($preparedField, intval(Arr::get($criteria->params, $value, $value)), $equalSign);
        }
      }
    }
  }

  protected function setSort($search, CDbCriteria $criteria)
  {
    if( empty($criteria->order) )
      return;

    $string = strtr($criteria->order, array("\n" => ' ', "\r" => '', '  ' => ' '));
    $string = trim(preg_replace('/\s+2/', '', $string));
    //$data = preg_split('/IF\([^\)]+\),|,/i', $string, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);
    $replace = [];
    preg_match_all('/IF\([^\)]+\)/i', $string, $matches);
    foreach($matches[0] as $key => $value)
    {
      $replace[$value] = ':par'.$key;
    }
    $string = strtr($string, $replace);
    $orderList = explode(',', $string);
    $sort = [];
    foreach($orderList as $order)
    {
      $order = trim($order);
      if( strpos($order, ':par') !== false )
      {
        continue;
      }
      list($key, $value) = explode(' ', trim($order));
      $sort[][trim($key)] = strtolower(trim($value));
    }
    $search->sort = $sort;
  }

  protected function getIndex()
  {
    return $this->getIndexPrefix().$this->index;
  }

  protected function getIndexPrefix()
  {
    return \Yii::app()->name.'_';
  }
}
