<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

class IndexerTest extends PHPUnit\Framework\TestCase
{
  public function testFacetIndexer()
  {
    $facetIndexer = \argilla\elasticSearch\common\ElasticFactory::createIndexer(\argilla\elasticSearch\common\ElasticFactory::FACET_INDEXER);
    $facetIndexer->reindex();
    $this->assertTrue(true);
  }

  public function testSearchIndexer()
  {
    $facetIndexer = \argilla\elasticSearch\common\ElasticFactory::createIndexer(\argilla\elasticSearch\common\ElasticFactory::SEARCH_INDEXER);
    $facetIndexer->reindex();
    $this->assertTrue(true);
  }
}