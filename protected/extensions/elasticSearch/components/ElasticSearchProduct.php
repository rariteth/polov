<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use YiiElasticSearch\Search;
use DaoFacet, Arr, CDbCriteria, FilterState, stdClass;


/*    $search->query = [
      'bool' => [
        'filter' => [
          ['term' => ['section_id' => 3]],
        ]
      ],
    ];*/

/*    $search->post_filter = [
      'bool' => [
        'must' => [
          ['term' => ['type_id' => 1]]
        ]
      ]
    ];*/

/*    $search->post_filter = [
      'bool' => [
        ['term' => ['type_id' => 1]]
      ]
    ];*/

/*    $search->query = [
      'match_all' => new \stdClass()
    ];*/
class ElasticSearchProduct
{
  private $index = 'facet_bulk';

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
        continue;

      $this->setAggregationForField($aggregations, $facet['parameter']);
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
      ]
    ];

    $this->setAggregationFilter($aggregations[$field], $field);
    /*    $aggregations[$field] = [
          'terms' => [
            'field' => $field,
            'size' => 10000
          ]
        ];*/
  }

  protected function setAggregationFilter(&$aggregations, $field)
  {
    $aggregations['filter'] = $this->termBuilder->buildFrom($field);
  }

  protected function extractAmounts(ResultSet $result)
  {
    $amounts = [];

    foreach($result->getFacets() as $parameter => $item)
    {
      foreach($item[$parameter]['buckets'] as $element)
      {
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

    $terms = [];
    $sql = strtr($criteria->condition, array("\n" => ' ', "\r" => '', '  ' => ' '));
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
          $terms[] = [$filed => intval(Arr::get($criteria->params, $value, $value))];
        }
      }
    }

    return $terms;
  }
}