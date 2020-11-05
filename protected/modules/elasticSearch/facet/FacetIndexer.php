<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\facet;
use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\common\components\ElasticIndexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\common\iterator\ProductDocumentIterator;
use argilla\modules\remainder\components\DumpByWarehouse;
use Yii, DaoFacet;
use CDbCriteria;

Yii::import('frontend.share.components.dao.DaoFacet');

class FacetIndexer implements IndexerInterface
{
  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $indexer = new ElasticIndexer(ElasticFactory::FACET_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $indexer->setChunkSize(1000);
    $indexer->setMappingAttributes($this->getAttributesForIndexation());
    $indexer->setDocumentIterator($this->createDocumentIterator());

    $indexer->reindex();

    \Yii::app()->cache->flush();
  }

  /**
   * @return DocumentIteratorInterface
   */
  public function createDocumentIterator()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);

    if( !empty($productIdList) )
      $criteria->addInCondition('id', $productIdList);

    $docIterator = new ProductDocumentIterator($criteria);

    //$dumpByWarehouse = new DumpByWarehouse();
    //$docIterator->attachEventHandler('onFetchData', [$dumpByWarehouse, 'fetch']);

    $docIterator->setDocumentFields($this->getAttributesForIndexation());

    return $docIterator;
  }

  protected function getAttributesForIndexation()
  {
    $daoFacet = new DaoFacet();
    $attributes = $daoFacet->getParametersByAttributes(['visible' => 1]);

    $attributes['visible'] = [
      'id' => 'productVisible',
      'name' => 'Видимость продукта для фильтрации на разводных',
      'parameter' => 'visible',
      'field_type' => 'product',
      'data_type' => 'integer',
      'filter_type' => 'checkbox',
      'eval_code' => '',
      'empty_missing' => 0,
    ];

    return $attributes;
  }
}