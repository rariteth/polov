<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\components;

use argilla\elasticSearch\common\components\terms\MustCondition;
use argilla\elasticSearch\common\components\terms\TermBuilder;
use Arr;
use CDbCriteria;
use YiiElasticSearch\Search;

class ElasticSearchBuilder
{

  private $search;

  /**
   * @var TermBuilder
   */
  private $termBuilder;

  /**
   * ElasticSearchBuilder constructor.
   *
   * @param string $index
   * @param string $type
   */
  public function __construct(string $index, string $type)
  {
    $this->search = new Search($index, $type);
    $this->stored_fields = [];
  }

  public function setTermBuilder(TermBuilder $termBuilder)
  {
    $this->termBuilder = $termBuilder;
  }

  public function buildSize($size)
  {
    $this->search->size = $size;

    return $this;
  }

  public function buildOffset($offset)
  {
    $this->search->from = $offset;

    return $this;
  }

  public function build()
  {
    return $this->search;
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return ElasticSearchBuilder
   */
  public function buildQueryFromDbCriteria(CDbCriteria $criteria)
  {
    $condition = $criteria->condition;
    $params = $criteria->params;
    $this->filterDefaultCondition($condition);
    $this->clearSpaces($condition);

    $query = $this->createQuery($condition, $params);
    $this->buildQuery($query);

    return $this;
  }

  public function buildSortingFromDbCriteria(CDbCriteria $criteria)
  {
    if( $sorting = $this->createSorting($criteria->order) )
      $this->search->sort = $sorting;

    return $this;
  }

  public function buildQuery($query)
  {
    $this->search->query = $query;

    return $this;
  }

  public function buildPostFilter($stateArray)
  {
    if( !empty($stateArray) )
    {
      $this->search->post_filter = $this->termBuilder->buildMustConditionFromArray($stateArray);
    }
    return $this;
  }

  public function buildAggregations($stateArray, $facetList)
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

    $this->search->aggs = $aggregations;

    return $this;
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
          'size' => 10000
        ];
    }
  }

  protected function filterDefaultCondition(&$condition)
  {
    //$pattern = '/\(\(\((.+)\) AND \(t.visible=.*\)\) AND \(t.parent IS NULL\)\) AND \(a.visible=.*\)/';
    $pattern1 = '~\(t.visible=1 AND a.visible=1\) AND \((?P<cond>.+)\)~';
    $pattern2 = '~\((?P<cond>.+)\) AND \(t.visible=1 AND a.visible=1\)~';

    while (preg_match($pattern1, $condition, $matches) || preg_match($pattern2, $condition, $matches))
    {
        if (isset($matches['cond']))
            $condition = $matches['cond'];
        else
            break;
    }

    return $condition;
  }

  protected function clearSpaces(&$condition)
  {
    $clearedCondition = strtr($condition, array("\n" => ' ', "\r" => '', '  ' => ' '));
    $clearedCondition = trim(preg_replace('/\s+2/', '', $clearedCondition));

    $condition = $clearedCondition;
  }

  /**
   * @param $condition
   * @param $params
   *
   * @return MustCondition
   */
  protected function createQuery(string $condition, array $params)
  {
    $elasticQuery = new MustCondition();

    if( $data = preg_split('/(\sAND\s)|(\sOR\s)/i', $condition, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE) )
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
            $valueList[] = Arr::get($params, $key);
          }

          $elasticQuery->addTerms('_id', $valueList);
        }
        else if( preg_match('/([^\=\<\>\!]+)(\=|\>|\<|\<\=|\>\=|\<\>|\!\=)([^\=]+)/i', $item, $matches) )
        {
          list($all, $filed, $equalSign, $value) = $matches;

          $preparedField = strtr($filed, ['a.' => 'assignment.', 't.' => '']);

          if( $preparedField == 'id' )
            $preparedField = '_id';
          $elasticQuery->addByEqualSing($preparedField, intval(Arr::get($params, $value, $value)), $equalSign);
        }
      }
    }

    return $elasticQuery;
  }

  protected function createSorting($order)
  {
    if( empty($order) )
      return null;

    $this->clearSpaces($order);

    //$data = preg_split('/IF\([^\)]+\),|,/i', $order, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);
    $replace = [];
    preg_match_all('/IF\([^\)]+\)/i', $order, $matches);
    foreach($matches[0] as $key => $value)
    {
      $replace[$value] = ':par'.$key;
    }

    $order = strtr($order, $replace);
    $orderList = explode(',', $order);
    $sort = [];
    foreach($orderList as $orderItem)
    {
      $orderItem = trim($orderItem);
      if( strpos($orderItem, ':par') !== false )
      {
        continue;
      }
      list($key, $value) = explode(' ', trim($orderItem));

      if (empty($value))
          $value = 'ASC';

      if (0 === strpos($key, 't.'))
          $key = substr($key, 2);

      $sort[][trim($key)] = strtolower(trim($value));
    }

    return $sort;
  }
}