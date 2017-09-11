<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\yiiElasticSearchExtended;

class SearchResult extends \YiiElasticSearch\SearchResult
{
  public function __construct(ResultSet $resultSet, array $result)
  {
    $this->_resultSet = $resultSet;
    $this->_index = $result['_index'];
    $this->_type = $result['_type'];
    $this->_id = $result['_id'];
    $this->_score = $result['_score'];
    $this->_source = isset($result['_source']) ? $result['_source'] : [];
    $this->_scriptFields = isset($result['fields']) ? $result['fields'] : array();
  }
}