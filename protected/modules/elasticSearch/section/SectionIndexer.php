<?php

namespace argilla\elasticSearch\section;
use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\common\components\ElasticIndexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\search\SearchIndexer;
use Yii;
use CDbCriteria;

Yii::import('frontend.share.components.dao.DaoFacet');

class SectionIndexer extends SearchIndexer implements IndexerInterface
{
  public $models = [];

  public $modelFields = [];

  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $indexer = new ElasticIndexer(ElasticFactory::SECTION_INDEXER, ElasticFactory::TYPE_ITEM);
    $indexer->setChunkSize(1000);
    $indexer->setSettings($this->getSettings());
    $indexer->setMapping($this->getMapping());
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

    $iteratorList = new IteratorList();

    foreach($this->models as $modelName => $table)
    {
      $docIterator = new SectionDocumentIterator($criteria, $table, 1000);
      $fields = $this->getAttributesForIndexation();
      if( $modelFields = \Arr::get($this->modelFields, $modelName) )
        $fields = array_merge($fields, [$modelFields]);
      $docIterator->setDocumentFields($fields);
      $docIterator->setModel($modelName);
      $iteratorList->addIterator($docIterator);
    }

    return $iteratorList;
  }

  protected function getAttributesForIndexation()
  {
    $attributes = [
      [
        'id' => 'name',
        'name' => 'Заголовок',
        'parameter' => 'name',
        'field_type' => 'item',
        'data_type' => 'string',
        'filter_type' => 'checkbox',
        'eval_code' => '',
        'empty_missing' => 0,
      ],
      [
        'id' => 'notice',
        'name' => 'Описание',
        'parameter' => 'notice',
        'field_type' => 'item',
        'data_type' => 'string',
        'filter_type' => 'checkbox',
        'eval_code' => '',
        'empty_missing' => 0,
      ],
      [
        'id' => 'content',
        'name' => 'Текст',
        'parameter' => 'content',
        'field_type' => 'item',
        'data_type' => 'string',
        'filter_type' => 'checkbox',
        'eval_code' => '',
        'empty_missing' => 0,
      ],
    ];

    $attributes['visible'] = [
      'id' => 'visible',
      'name' => 'Видимость',
      'parameter' => 'visible',
      'field_type' => 'product',
      'data_type' => 'integer',
      'filter_type' => 'checkbox',
      'eval_code' => '',
      'empty_missing' => 0,
      'no_search' => true
    ];

    return $attributes;
  }

  protected function getMapping()
  {
    $properties = [
      'all' => [
        'type' => 'string',
        'analyzer' => 'russian',
      ],
      'keywords' => [
        'type' => 'string',
        'analyzer' => 'russian_without_stemmer',
      ],
      'all_with_parts' => [
        'type' => 'string',
        'analyzer' => 'part_compare',
      ],
    ];

    return $properties;
  }
}