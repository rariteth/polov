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
use YiiElasticSearch\Search;
use DaoFacet, Arr, CDbCriteria, FilterState, CHtml;

class ElasticSearchProduct
{
  public $index = 'facet';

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
    $this->client = new Connection();
    $this->daoFacet = new DaoFacet();
    $this->termBuilder = new TermBuilder();
  }

  public function getAmounts($criteria, FilterState $state)
  {
    $facetList = $this->daoFacet->getParametersByAttributes(['visible' => 1]);
    $filterTypeList = CHtml::listData($facetList, 'parameter', 'filter_type');
    $this->termBuilder->setFilterTypeList($filterTypeList);

    $search = new Search($this->index, $this->type);
    $search->size = 100000;
    $search->stored_fields = [];

    $stateArray = $state->toArray();
    $this->setQuery($search, $criteria);
    $this->setPostFilter($search, $stateArray);
    $this->setAggregations($search, $stateArray, $facetList);

    $result = $this->client->search($search);
    $amounts = $this->extractAmounts($result, $filterTypeList);
    $productIdList = $this->extractProductIdList($result);

    return [$amounts, $productIdList, $result->getTotal()];
  }

  public function getSimilar($query)
  {
    $search = new Search($this->index, $this->type);
    $search->size = 30;
    $search->stored_fields = [];

    $search->query = $query;

    $result = $this->client->search($search);
    $productIdList = $this->extractProductIdList($result);

    return $productIdList;
  }

  protected function setQuery($search, $criteria)
  {
    $condition = new MustCondition();
    foreach($this->parsTerms($criteria) as $term)
    {
      if( Arr::isNested($term) )
        $condition->addTerms(key($term), reset($term));
      else
        $condition->addTerm(key($term), $term);
    }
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

    if( $filterType === "range" )
    {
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
    }
    else
    {
      $aggregations[$field]['aggs'][$field]['terms'] = [
        'field' => $field,
        'size' => 10000
      ];
    }
  }

  protected function extractAmounts(ResultSet $result, $filterTypeList)
  {
    $amounts = [];

    foreach($result->getFacets() as $parameter => $item)
    {
      foreach($item[$parameter]['buckets'] as $key => $element)
      {
        if( Arr::get($filterTypeList, $parameter) == 'range' )
        {
          $amounts[$parameter][$key] = $element['doc_count'];
        }
        else
          $amounts[$parameter][$element['key']] = $element['doc_count'];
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

  protected function parsTerms(CDbCriteria $criteria)
  {
    preg_match('/\(\(\((.+)\) AND \(t.visible=.*\)\) AND \(t.parent IS NULL\)\) AND \(a.visible=.*\)/', $criteria->condition, $matches);

    $terms = [];
    $sql = strtr($matches[1], array("\n" => ' ', "\r" => '', '  ' => ' '));
    $sql = trim(preg_replace('/\s+2/', '', $sql));

    if( $data = preg_split('/(\sAND\s)|(\sOR\s)/i', $sql, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE) )
    {
      foreach($data as $item)
      {
        $item = strtr($item, [' ' => '']);
        if( preg_match('/(t.id)IN\((.+)\)/i', $item, $matches) )
        {
          $valueList = [];
          $paramList = explode(',', $matches[2]);
          foreach($paramList as $key)
          {
            $valueList[] = Arr::get($criteria->params, $key);
          }

          $terms[] = ['_id' => $valueList];

          continue;
        }

        $item = trim($item, '()');
        if( preg_match('/([^\=]+)\=([^\=]+)/i', $item, $matches) )
        {

          list($all, $filed, $value) = $matches;

          $preparedField = strtr($filed, ['a.' => 'assignment.', 't.' => '']);
          $terms[] = [$preparedField=> intval(Arr::get($criteria->params, $value, $value))];
        }
      }
    }

    return $terms;
  }
}