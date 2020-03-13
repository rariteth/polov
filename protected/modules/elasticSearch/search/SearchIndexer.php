<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\elasticSearch\search;


use argilla\elasticSearch\common\components\ElasticIndexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use CDbCriteria;
use argilla\elasticSearch\search\models\ElasticSearch;


class SearchIndexer implements IndexerInterface
{
  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $indexer = new ElasticIndexer(ElasticFactory::SEARCH_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $indexer->setChunkSize(1000);
    $indexer->setSettings($this->getSettings());
    $indexer->setMapping($this->getMapping());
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

    $docIterator = new SearchDocumentIterator($criteria);
    $docIterator->setDocumentFields($this->getAttributesForIndexation());

    return $docIterator;
  }

  protected function getAttributesForIndexation()
  {
    $searchAttribute = new ElasticSearch();
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'boost DESC';

    $attributes = $searchAttribute->findAll($criteria);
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

  protected function getSettings()
  {
    $settings['analysis'] = [];


    $settings['analysis']['filter'] = [
      'russian_stop' => [
        'type' => 'stop',
        'stopwords' => 'а,без,более,бы,был,была,были,было,быть,в,вам,вас,весь,во,вот,все,всего,всех,вы,где,да,даже,для,до,его,ее,если,есть,еще,же,за,здесь,и,из,или,им,их,к,как,ко,когда,кто,ли,либо,мне,может,мы,на,надо,наш,не,него,нее,нет,ни,них,но,ну,о,об,однако,он,она,они,оно,от,очень,по,под,при,с,со,так,также,такой,там,те,тем,то,того,тоже,той,только,том,ты,у,уже,хотя,чего,чей,чем,что,чтобы,чье,чья,эта,эти,это,я,a,an,and,are,as,at,be,but,by,for,if,in,into,is,it,no,not,of,on,or,such,that,the,their,then,there,these,they,this,to,was,will,with',
      ],
      'russian_stemmer' => [
        'type' => 'stemmer',
        'language' => 'russian'
      ],
    ];

    $settings['analysis']['analyzer'] = [
      'russian_without_stemmer' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'standard',
        'filter' => [
          'lowercase',
          'russian_morphology',
          'english_morphology',
          'russian_stop',
        ],
      ],
      'russian' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'standard',
        'filter' => [
          'lowercase',
          'russian_morphology',
          'english_morphology',
          'russian_stop',
          'russian_stemmer',
        ],
      ],
      'part_compare' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'ngram_tokenizer',
        'filter' => [
          'lowercase',
        ],
      ],
    ];

    $settings['analysis']['tokenizer'] = [
      'ngram_tokenizer' => [
        "type" => "ngram",
        "min_gram" => 2,
        "max_gram" => 15,
        "token_chars" => [
          "letter",
          "digit",
          "symbol"
        ]
      ]
    ];


    return $settings;
  }

  protected function getMapping()
  {
    $properties = [
      'name' => [
        'type' => 'string', 'fielddata' => true
      ],
      'description' => [
        'type' => 'string', 'fielddata' => true
      ],
      'parameter' => [
        'type' => 'string', 'fielddata' => true
      ],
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