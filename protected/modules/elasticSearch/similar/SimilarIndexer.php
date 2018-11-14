<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar;

use argilla\elasticSearch\common\components\Indexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\ElasticSearchSimilarProduct;

class SimilarIndexer implements IndexerInterface
{
  public function reindex()
  {
    $indexer = new Indexer(ElasticFactory::SIMILAR_INDEXER, 'product');
    $indexer->setChunkSize(1000);

    $attributes = $this->getAttributesForIndexation();

    $indexer->setMappingAttributes($attributes);
    $indexer->setDocumentIterator($this->createDocumentIterator());

    $indexer->reindex();

    \Yii::app()->cache->flush();
  }

  protected function getAttributesForIndexation()
  {
    $similarProduct = new ElasticSearchSimilarProduct();
    $attributes = $similarProduct->getAllSimilarAttributes();
    $this->setIndexAttributes($attributes);
    $this->reindex();
  }
}