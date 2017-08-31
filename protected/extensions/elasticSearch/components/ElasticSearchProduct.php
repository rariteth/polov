<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use argilla\elasticSearch\components\terms\TermBuilder;
use YiiElasticSearch\Search;
use DaoFacet, Arr, CDbCriteria, FilterState, stdClass;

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
    $this->client = new Connection();
    $this->daoFacet = new DaoFacet();
    $this->termBuilder = new TermBuilder();
  }

  public function getAmounts($criteria, FilterState $state)
  {
    $search = new Search($this->index, $this->type);
    $search->size = 100000;
    $search->stored_fields = [];

    $this->setQuery($search, $criteria);
    $this->setPostFilter($search, $state);
    $this->setAggregations($search, $state);

    $result = $this->client->search($search);

    $amounts = $this->extractAmounts($result);
    $productIdList = $this->extractProductIdList($result);

    return [$amounts, $productIdList, $result->getTotal()];
  }

  protected function setQuery($search, $criteria)
  {
    $query = [];
    foreach($this->parsTerms($criteria) as $term)
    {
      $query['bool']['filter'][]['term'] = $term;
    }
    $search->query = $query;
  }

  protected function setPostFilter($search, FilterState $state)
  {
    if( !$state->isEmpty() )
    {
      $postFilter = [];
      foreach($state->toArray() as $filed => $value)
      {
        $postFilter['bool']['must'][]['term'] = [$filed => key($value)];
      }
      $search->post_filter = $postFilter;
    }
  }

  protected function setAggregations($search, FilterState $state)
  {
    $this->termBuilder->setState($state->toArray());
    $facets = $this->daoFacet->getParametersByAttributes(['visible' => 1]);

    $aggregations = [];
    foreach($facets as $facet)
    {
      if( $facet['parameter'] == 'price' )
      {
        $field = $facet['parameter'];
        $aggregations[$field]['aggs'][$field]['range'] = [
          'field' => $field,
          'keyed' => true,
          'ranges' => [
            ['key' => '0-499', 'to' => 500],
            ['key' => '500-999', 'from' => 500, 'to' => 1000],
            ['key' => '1000-1499', 'from' => 1000, 'to' => 1500],
            ['key' => '1500-1999', 'from' => 1500, 'to' => 2000],
            ['key' => '2000-2999', 'from' => 2000, 'to' => 3000],
            ['key' => '3000-4999', 'from' => 3000, 'to' => 4000],
            ['key' => '5000-9999', 'from' => 5000, 'to' => 10000],
            ['key' => '10000-9999999', 'from' => 10000]
          ]
        ];

        $aggregations[$field]['filter'] = $this->termBuilder->buildFrom($field);
      }
      else
      {
        $this->setAggregationForField($aggregations, $facet['parameter']);
      }
    }

    $search->aggs = $aggregations;
  }

  protected function setAggregationForField(&$aggregations, $field)
  {
    $aggregations[$field] = [
      'aggs' => [
        $field => [
          'terms' => [
            'field' => $field,
            'size' => 10000
          ]
        ]
      ],
      'filter' => $this->termBuilder->buildFrom($field)
    ];
  }

  protected function extractAmounts(ResultSet $result)
  {
    $amounts = [];

    foreach($result->getFacets() as $parameter => $item)
    {
      foreach($item[$parameter]['buckets'] as $key => $element)
      {
        if( $parameter == 'price' )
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
    $criteria->condition;

    preg_match('/\(\(\(([^\(\)]+)\) AND \(t.visible=.*\)\) AND \(t.parent IS NULL\)\) AND \(a.visible=.*\)/', $criteria->condition, $matches);

    $terms = [];
    $sql = strtr($matches[1], array("\n" => ' ', "\r" => '', '  ' => ' '));
    $sql = trim(preg_replace('/\s+2/', '', $sql));

    if( $data = preg_split('/(AND)|(OR)/i', $sql, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE) )
    {
      foreach($data as $item)
      {
        $item = strtr($item, [' ' => '']);
        if( preg_match('/([^\=]+)\=([^\=]+)/i', $item, $matches) )
        {
          list($all, $filed, $value) = $matches;
          $filed = strtr($filed, ['a.' => '']);
          $terms[] = ['assignment.'.$filed => intval(Arr::get($criteria->params, $value, $value))];
        }
      }
    }

    return $terms;
  }

  protected function setAggregationRange(&$aggregations, $field)
  {
    /*    $ranges = [];
        foreach($ranges as $range)
        {

        }

        $aggregations[$field]['aggs'][$field]['terms']['ranges'] = ;

        "ranges" : [
                        { "to" : 50 },
                        { "from" : 50, "to" : 100 },
                        { "from" : 100 }
                    ]*/
  }
}