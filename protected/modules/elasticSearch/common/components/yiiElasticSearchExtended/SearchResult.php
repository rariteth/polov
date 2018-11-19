<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\components\yiiElasticSearchExtended;

class SearchResult extends \YiiElasticSearch\SearchResult
{
  public function __construct(ResultSet $resultSet, array $result)
  {
    parent::__construct($resultSet, $result);
  }
}