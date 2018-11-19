<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\ElasticClient;
use argilla\elasticSearch\common\ElasticFactory;

class SearchClient extends ElasticClient
{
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

  protected function doSearch($searchQuery, $offset = 0, $size = 100)
  {
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().ElasticFactory::SEARCH_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQuery($searchQuery);

    $result = $this->getConnection()->search($searchBuilder->build());
    $productIdList = $this->extractIdList($result);

    return $productIdList;
  }
}