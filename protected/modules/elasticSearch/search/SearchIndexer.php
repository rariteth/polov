<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search;

use argilla\elasticSearch\common\components\ProductSearchDocumentIterator;
use argilla\elasticSearch\common\components\Indexer;
use argilla\elasticSearch\common\components\IndexerInterface;
use argilla\elasticSearch\common\ElasticFactory;
use Yii, CDbCriteria;
use SimilarItem;

Yii::import('backend.modules.product.modules.elasticSearch.models.ElasticSearch');

class SearchIndexer implements IndexerInterface
{
  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $indexer = new Indexer(ElasticFactory::FACET_INDEXER, 'product');
    $indexer->setChunkSize(1000);
    $indexer->setMappingAttributes($this->getAttributesForIndexation());
    $indexer->setDocumentIterator($this->createDocumentIterator());

    $indexer->reindex();

    \Yii::app()->cache->flush();
  }


  public function reindexSearch()
  {
     $searchAttributes = new ElasticSearch();
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'boost DESC';
    $attributes = $searchAttributes->findAll($criteria);

    $this->setIndexAttributes($attributes);
    $this->reindex();
  }

  protected function createMapping($index)
  {
    $properties = [
      'name' => [
        'type' => 'string', 'fielddata' => true
      ],
      'name_ex' => [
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
      ]
    ];

    $settings = [
      'analysis' => [
        'filter' => [
          'russian_stop' => [
            'type' => 'stop',
            'stopwords' => 'а,без,более,бы,был,была,были,было,быть,в,вам,вас,весь,во,вот,все,всего,всех,вы,где,да,даже,для,до,его,ее,если,есть,еще,же,за,здесь,и,из,или,им,их,к,как,ко,когда,кто,ли,либо,мне,может,мы,на,надо,наш,не,него,нее,нет,ни,них,но,ну,о,об,однако,он,она,они,оно,от,очень,по,под,при,с,со,так,также,такой,там,те,тем,то,того,тоже,той,только,том,ты,у,уже,хотя,чего,чей,чем,что,чтобы,чье,чья,эта,эти,это,я,a,an,and,are,as,at,be,but,by,for,if,in,into,is,it,no,not,of,on,or,such,that,the,their,then,there,these,they,this,to,was,will,with',
          ],
          'russian_stemmer' => [
            'type' => 'stemmer',
            'language' => 'russian'
          ]
        ],
        'analyzer' => [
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
              'russian_stemmer'
            ],
          ]
        ]
      ]
    ];

    $result = $this->client->putMapping($index, $this->type, $properties, $settings);
  }

  protected function getIterator(array $productIdList = null, $index)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);

    if( !empty($productIdList) )
      $criteria->addInCondition('id', $productIdList);

    $docIterator = new ProductSearchDocumentIterator($criteria);
    $docIterator->setDocumentFields($this->getIndexAttributes());

    return $docIterator;
  }

  protected function getAttributesForIndexation()
  {
    $attributes = [];

    foreach(\argilla\elasticSearch\search\models\ElasticSearch::model()->findAll() as $item)
    {
      $attributes[$item['parameter']] = [
        'field_type' => $item['field_type'],
        'data_type' => $item['data_type'],
        'parameter' => $item['parameter'],
        'eval_code' => $item['eval_code']
      ];
    }

    $attributes['dump'] = [
      'field_type' => 'product',
      'data_type' => 'integer',
      'parameter' => 'dump'
    ];

    return $attributes;
  }
}