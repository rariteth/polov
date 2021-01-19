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
    if( !($productIdList = $this->simpleSearch($query, $offset, $size)) )
    {
      if( !($productIdList = $this->partCompareSearch($query, 0, $offset, $size)) )
      {
        if( !($productIdList = $this->fuzzySearch($query, 1, $offset, $size)) )
        {
          $productIdList = $this->fuzzySearch($query, 2, $offset, $size);
        }
      }
    }


    return $productIdList;
  }


  public function partCompareSearch($query, $fuzzy = 'auto', $offset = 0, $size = 100)
  {
    /*   $searchQuery = [
          'simple_query_string' => [
            'query' => $query,
            'fields' => [
              'keywords_with_parts',
            ],
            'default_operator' => 'and',
          ]
        ];*/

    $searchQuery = [
      'match' => [
        'all_with_parts' => [
          'query' => $query,
          'fuzziness' => $fuzzy, // 0, 1, 2
          'operator' => 'and',
          //'prefix_length' => sizeof($query),
          //'max_expansions' => 100
        ]
      ]
    ];

    return $this->doSearch($searchQuery, $offset, $size);
  }

  public function simpleSearch($query, $offset = 0, $size = 100)
  {
    //Поиск прямого вхождения
    $searchQuery = [
      'simple_query_string' => [
        'query' => $query,
        'fields' => [
          'name_strictly^5',
          'name^4',
          'all^3',
          'all_extended^2',
          'all_ngram^1',
          //'tags^1',
        ],
        'default_operator' => 'and'
      ]
    ];

    //Поиск прямого вхождения
/*    $searchQuery = [
      'simple_query_string' => [
        'query' => $query,
        'fields' => [
          'keywords',
          //'all',
        ],
        'default_operator' => 'and'
      ]
    ];*/

    //https://alexeykalina.github.io/technologies/elasticsearch-fulltextsearch.html
    /*$searchQuery = [
      "bool" => [
        "should" => [
          [
            "match_phrase" => [
              "all_with_parts" => [
                "query" => $query,
                "boost" => 2
              ]
            ]
          ],
          [
            "match" => [
              "all_with_parts" => [
                "query" => $query
              ]
            ]
          ],
        ]
      ]
    ];*/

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
}