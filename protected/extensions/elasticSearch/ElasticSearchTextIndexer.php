<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

use argilla\elasticSearch\components\ProductSearchDocumentIterator;
use Yii, CDbCriteria, ElasticSearch;

Yii::import('backend.modules.product.modules.elasticSearch.models.ElasticSearch');

class ElasticSearchTextIndexer extends ElasticSearchIndexer
{
  protected $alias = 'search';

  public function reindexSearch()
  {
    /**
     * Индексировать
     * Имя
     * Описание
     * Параметры
     * Теги
     */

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
    $docIterator->setIndex($index);
    $docIterator->setType($this->type);

    return $docIterator;
  }
}