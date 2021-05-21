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
  protected $index = ElasticFactory::SEARCH_INDEXER;

  protected $type = ElasticFactory::TYPE_PRODUCT;

  public function search($query, $offset = 0, $size = 100)
  {
    if( !($productIdList = $this->strictSearch($query, $offset, $size)) )
    {
      //if( !($productIdList = $this->partCompareSearch($query, $offset, $size)) )
      //{
        if( !($productIdList = $this->extendedSearch($query, $offset, $size)) )
        {
          if( !($productIdList = $this->fuzzySearch($query, 1, $offset, $size)) )
          {
            $productIdList = $this->fuzzySearch($query, 2, $offset, $size);
          }
        }
      //}
    }

    return $productIdList;
  }


  public function partCompareSearch($query, $offset = 0, $size = 100)
  {
    $query = $this->escapeQuery($query);

       $searchQuery = [
          'simple_query_string' => [
            'query' => $query,
            'fields' => [
              'all_part'
            ],
            'default_operator' => 'and',
          ]
        ];

    return $this->doSearch($searchQuery, $offset, $size);
  }

  public function strictSearch($query, $offset = 0, $size = 100)
  {
    $query= $this->escapeQuery($query);

    //Поиск прямого вхождения
    $searchQuery = [
      'simple_query_string' => [
        'query' => $query,
        'fields' => [
          'name_strictly^5', // полное вхождение
          'all_part^4', // частичное вхождение
          //'name^2',
          //'all^2',
//          'all_extended^2',
//          'all_ngram^1',
          //'tags^1',
        ],
        'default_operator' => 'and'
      ]
    ];

    return $this->doSearch($searchQuery, $offset, $size);
  }

  public function extendedSearch($query, $offset = 0, $size = 100)
  {
    $searchQuery = [
      'simple_query_string' => [
        'query' => $query,
        'fields' => [
          'name_strictly^5',
          'all_part^4',
          'name^3',
          'all^2',
          'all_extended^1',
          'all_ngram^1',
          'tags^1',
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
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().$this->index, $this->type);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQuery($searchQuery);

    $result = $this->getConnection()->search($searchBuilder->build());
    $productIdList = $this->extractIdList($result);

    return $productIdList;
  }

  /**
   * Экранирует зарезервированные в elastic символы
   * @param $query
   *
   * @return string
   */
  protected function escapeQuery($query)
  {
    //return  $query;
    return addcslashes($query ,'+-=&|><!(){}[]^"~*?:\/ ');
  }
}