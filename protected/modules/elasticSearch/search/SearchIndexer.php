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
use Yii;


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
      'no_search' => true
    ];

    $attributes['dump'] = [
      'field_type' => 'product',
      'data_type' => 'integer',
      'parameter' => 'dump',
      'no_search' => true
    ];

    return $attributes;
  }

  protected function getSettings()
  {
    $settings['analysis'] = [];

    $settings['analysis']['filter'] = $this->getSettingsFilter();
    $settings['analysis']['char_filter'] = $this->getSettingsCharFilter();
    $settings['analysis']['tokenizer'] = $this->getTokenizer();
    $settings['analysis']['analyzer'] = $this->getSettingAnalyzer();

    return $settings;
  }

  protected function getSettingsFilter(): array
  {
    return [
      'rus_eng_stop_words' => [
        'type' => 'stop',
        'stopwords' => 'а,без,более,бы,был,была,были,было,быть,в,вам,вас,весь,во,вот,все,всего,всех,вы,где,да,даже,для,до,его,ее,если,есть,еще,же,за,здесь,и,из,или,им,их,к,как,ко,когда,кто,ли,либо,мне,может,мы,на,надо,наш,не,него,нее,нет,ни,них,но,ну,о,об,однако,он,она,они,оно,от,очень,по,под,при,с,со,так,также,такой,там,те,тем,то,того,тоже,той,только,том,ты,у,уже,хотя,чего,чей,чем,что,чтобы,чье,чья,эта,эти,это,я,a,an,and,are,as,at,be,but,by,for,if,in,into,is,it,no,not,of,on,or,such,that,the,their,then,there,these,they,this,to,was,will,with',
      ],
      'russian_stemmer' => [
        'type' => 'stemmer',
        'language' => 'russian'
      ],
      'english_stemmer' => [
        'type' => 'stemmer',
        'language' => 'english'
      ],
      'synonym_list' => [
        'type' => 'synonym',
        'ignore_case' => true,
        'synonyms' => $this->getSynonyms(),
      ]
    ];
  }

  protected function getSettingsCharFilter(): array
  {
    return [
      'rus_eng_key_replace' => [
        'type' => 'mapping',
        'mappings' => [
          "a => ф",
          "b => и",
          "c => с",
          "d => в",
          "e => у",
          "f => а",
          "g => п",
          "h => р",
          "i => ш",
          "j => о",
          "k => л",
          "l => д",
          "m => ь",
          "n => т",
          "o => щ",
          "p => з",
          "r => к",
          "s => ы",
          "t => е",
          "u => г",
          "v => м",
          "w => ц",
          "x => ч",
          "y => н",
          "z => я",
          "A => Ф",
          "B => И",
          "C => С",
          "D => В",
          "E => У",
          "F => А",
          "G => П",
          "H => Р",
          "I => Ш",
          "J => О",
          "K => Л",
          "L => Д",
          "M => Ь",
          "N => Т",
          "O => Щ",
          "P => З",
          "R => К",
          "S => Ы",
          "T => Е",
          "U => Г",
          "V => М",
          "W => Ц",
          "X => Ч",
          "Y => Н",
          "Z => Я",
          "[ => х",
          "] => ъ",
          "; => ж",
          "< => б",
          "> => ю",
          "' => э",
        ]
      ]
    ];
  }

  protected function getSettingAnalyzer(): array
  {
    return [
      'rus_eng' => [
        //'char_filter' => ['html_strip', 'rus_eng_key_replace'],
        'char_filter' => ['html_strip'], // здесь
        'tokenizer' => 'standard',
        'filter' => [
          'lowercase',
          //'synonym_list', // синонмы не работают корректно с rus_eng_key_replace
          'russian_morphology',
          'english_morphology',
          'russian_stemmer',
          'english_stemmer',
          'rus_eng_stop_words',
        ],
      ],

      'rus_eng_synonym' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'standard',
        'filter' => [
          'lowercase',
          'synonym_list',
          'russian_morphology',
          'english_morphology',
          'russian_stemmer',
          'english_stemmer',
          'rus_eng_stop_words',
        ],
      ],

      'without_stemmer' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'strict_tokenizer',
        'filter' => [
          'lowercase',
          'synonym_list',
        ],
      ],

      'ngram' => [
        'char_filter' => ['html_strip'],
        'tokenizer' => 'ngram_tokenizer',
        'filter' => [
          'lowercase',
        ],
      ],

      'part' => [
        'tokenizer' => 'part_tokenizer',
        'filter' => [
          'lowercase',
        ]
      ]
    ];
  }

  /**
   * @link https://devacademy.ru/article/effektivnaya-nastrojka-elasticsearch/
   * @return array|array[]
   */
  protected function getTokenizer(): array
  {
    return [
      'ngram_tokenizer' => [
        "type" => "ngram",
        "min_gram" => 3,
        "max_gram" => 15,
        "token_chars" => [
          "letter",
          "digit",
          "symbol"
        ]
      ],
      'strict_tokenizer' => [
        "type" => "ngram",
        "min_token_length" => 10,
        "token_chars" => [
          "letter",
          "digit",
          "symbol",
          "punctuation"
        ]
      ],
      'part_tokenizer' => [
        "type" => "ngram",
        "min_gram" => 3,
        "max_gram" => 30,
        "token_chars" => [
          "letter",
          "digit",
          "symbol",
          "punctuation"
        ]
      ]
    ];
  }

  protected function getMapping()
  {
    $properties = [
      'name_strictly' => [
        'analyzer' => 'without_stemmer',
        'type' => 'string',
      ],

      'name' => [
        'analyzer' => 'rus_eng_synonym',
        'type' => 'string',
      ],

      'all' => [
        'type' => 'string',
        'analyzer' => 'rus_eng_synonym',
      ],

      'all_extended' => [
        'type' => 'string',
        'analyzer' => 'rus_eng',
      ],

      'all_ngram' => [
        'type' => 'string',
        'analyzer' => 'ngram',
      ],

      'all_part' => [
        'type' => 'string',
        'analyzer' => 'part',
      ]
    ];

    return $properties;
  }

  protected function getSynonyms()
  {
    $data = Yii::app()->db->createCommand()
      ->select('data')
      ->from('{{seo_search_synonym}}')
      ->where('id = 1')
      ->queryScalar();
    $rows = explode(PHP_EOL, $data);
    $rows = array_map(function ($row) {
      $words = explode(',', $row);
      $words = array_map('trim', $words);
      $row = implode(', ', $words);

      return $row;
    }, $rows);

    $data = array_filter($rows, function ($string) {
      return !empty($string);
    });

    return $data;
  }
}