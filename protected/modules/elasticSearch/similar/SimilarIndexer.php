<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar;

use argilla\elasticSearch\common\components\ElasticIndexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use argilla\elasticSearch\common\iterator\ProductDocumentIterator;
use argilla\elasticSearch\similar\models\Similar;
use argilla\elasticSearch\similar\models\SimilarItem;
use CDbCriteria;

class SimilarIndexer implements IndexerInterface
{
  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $indexer = new ElasticIndexer(ElasticFactory::SIMILAR_INDEXER, ElasticFactory::TYPE_PRODUCT);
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
    $docIterator->setDocumentFields($this->getAttributesForIndexation());

    return $docIterator;
  }
  public function getAttributesForIndexation()
  {
    $attributes = [];

    foreach(SimilarItem::model()->findAll() as $item)
    {
      $attributes[$item['parameter']] = [
        'field_type' => $item['field_type'],
        'data_type' => $item['data_type'],
        'parameter' => $item['parameter'],
        'eval_code' => $item['eval_code']
      ];
    }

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

    $attributes['dump'] = [
      'field_type' => 'product',
      'data_type' => 'integer',
      'parameter' => 'dump'
    ];

    return $attributes;
  }
}