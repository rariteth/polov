<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\components\yiiElasticSearchExtended;

class ResultSet extends \YiiElasticSearch\ResultSet
{
  /**
   * @return array the facets
   */
  public function getFacets()
  {
    return isset($this->_raw['aggregations']) ? $this->_raw['aggregations'] : array();
  }

  /**
   * @return array|\YiiElasticSearch\SearchResult[]
   */
  public function getResults()
  {
    $hits = array();
    foreach($this->_raw['hits']['hits'] as $hit) {
      $hits[] = new SearchResult($this, $hit);
    }
    return $hits;
  }
}