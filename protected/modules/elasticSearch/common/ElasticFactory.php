<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common;

use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\facet\FacetIndexer;
use argilla\elasticSearch\search\SearchIndexer;
use argilla\elasticSearch\similar\SimilarIndexer;

class ElasticFactory
{
  const FACET_INDEXER = 'facet';

  const SEARCH_INDEXER = 'search';

  const SIMILAR_INDEXER = 'similar';

  const TYPE_PRODUCT = 'product';

  /**
   * @param string $indexerName
   *
   * @return IndexerInterface
   */
  public static function createIndexer(string $indexerName)
  {
    switch($indexerName)
    {
      case self::FACET_INDEXER:
        return new FacetIndexer();
      case self::SEARCH_INDEXER:
        return new SearchIndexer();
      case self::SIMILAR_INDEXER:
        return new SimilarIndexer();

    }

    throw new \RuntimeException($indexerName.' не известный тип нидексатора');
  }

  public static function createClient()
  {

  }
}