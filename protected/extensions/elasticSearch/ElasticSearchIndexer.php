<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\elasticSearch;

use argilla\core\process\ProgressProcess;
use argilla\elasticSearch\components\ProductDocumentIterator;
use YiiElasticSearch\Document;
use argilla\elasticSearch\components\yiiElasticSearchExtended\Connection;
use argilla\core\buffer\Buffer;
use Yii, Exception, CDbCriteria;
use Arr,  DaoFacet, Utils;

Yii::import('frontend.helpers.Utils');
Yii::import('frontend.share.components.dao.*');

class ElasticSearchIndexer
{
  protected $alias = 'facet';

  /**
   * @var Connection
   */
  protected $client;

  protected $type = 'products';

  private $chunkSize;

  /** @var ProgressProcess */
  protected $process;

  protected $indexAttributes;

  public function __construct($chunkSize = 1000)
  {
    $this->chunkSize = $chunkSize;
    $this->client = Yii::app()->esConnection ?? new Connection();
  }

  /**
   * @throws Exception
   */
  public function reindexFilter()
  {
    $this->setIndexAttributes($this->getAttributesForIndexation());
    $this->reindex();
    Yii::app()->cache->flush();
  }

  /**
   * @throws Exception
   */
  public function reindexSimilar()
  {
    $this->alias = 'similar';
    $similarProduct = new ElasticSearchSimilarProduct();
    $attributes = $similarProduct->getAllSimilarAttributes();
    $this->setIndexAttributes($attributes);
    $this->reindex();
  }

  protected function setIndexAttributes(array $indexAttributes)
  {
    $this->indexAttributes = $indexAttributes;
  }

  /**
   * @throws \ReflectionException
   */
  protected function reindex()
  {
    $this->process = ProgressProcess::getInstance('ESIndexer'.Utils::toCamelCase($this->getAlias()));
    $this->process->setDescription('Обновления индекса фасетов в ElasticSearch');
    $this->process->setFlushSize(50);

    try
    {
      $newIndex = ESHelper::getIndexPrefix().time();

      if( $this->client->mappingExists($this->getAlias()) )
      {
        $data = $this->client->getIndexByAlias($this->getAlias());
        $oldIndex = key($data);
        $this->createMapping($newIndex);
        $this->index([], $newIndex);
        $this->checkoutAlias($oldIndex, $newIndex, $this->getAlias());
        $this->deleteIndex($oldIndex);
      }
      else
      {
        $this->firstIndex($newIndex);
      }
    }
    catch(Exception $e)
    {
      throw $e;
    }
  }

  protected function getIndexAttributes()
  {
    return $this->indexAttributes;
  }

  protected function firstIndex($index)
  {
    $this->createMapping($index);
    $this->index([], $index);
    $this->setAlias($index, $this->getAlias());
  }

  protected function createMapping($index)
  {
    $properties = [];

    foreach($this->getIndexAttributes() as $item)
    {
      $properties[$item['parameter']]['type'] = empty($item['data_type']) ? 'integer' : $item['data_type'];

      if( $item['data_type'] === "string" )
      {
        //$properties[$item['parameter']]['fielddata'] = true;
        $properties[$item['parameter']]['index'] = "not_analyzed";
        $properties[$item['parameter']]['type'] = "keyword";
      }
    }

    $result = $this->client->putMapping($index, $this->type, $properties);
  }

  protected function deleteIndex($index)
  {
    if( $this->client->mappingExists($index) )
    {
      $doc = new Document();
      $doc->setIndex($index);
      $result = $this->client->delete($doc);
    }
  }

  protected function index(array $productIdList = null, $index)
  {
    $docIterator = $this->getIterator($productIdList, $index);
    $this->process->start('Индексация данных');
    $this->process->setProgressMaxValue($docIterator->totalItemCount);

    $buffer = new Buffer($this->chunkSize);
    $buffer->setOnFullEventHandler(function ($document) {
      $response = $this->client->multiIndex($document);
    });

    /**
     * @var Document $document
     */
    foreach($docIterator as $document)
    {
      if( Arr::get($document->getSource(), 'assignment.visible') == '1' )
      {
        $buffer->add($document);
      }
      $this->process->increaseProgress();
    }

    $buffer->raiseEventOnFull();
    $this->process->finish('Индексация завершена');
  }

  protected function getIterator(array $productIdList = null, $index)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);

    if( !empty($productIdList) )
      $criteria->addInCondition('id', $productIdList);

    $docIterator = new ProductDocumentIterator($criteria);
    $docIterator->setDocumentFields($this->getIndexAttributes());
    $docIterator->setIndex($index);
    $docIterator->setType($this->type);

    return $docIterator;
  }

  protected function setAlias($index, $alias)
  {
    $result = $this->client->aliases([
      'add' => ['index' => $index, 'alias' => $alias],
    ]);
  }

  protected function checkoutAlias($indexOld, $indexNew, $alias)
  {
    $result = $this->client->aliases([
      ['remove' => ['index' => $indexOld, 'alias' => $alias]],
      ['add' => ['index' => $indexNew, 'alias' => $alias]],
    ]);
  }

  protected function getAlias()
  {
    return ESHelper::getIndexPrefix().$this->alias;
  }

  protected function getAttributesForIndexation()
  {
    $daoFacet = new DaoFacet();
    $attributes = $daoFacet->getParametersByAttributes(['visible' => 1]);

    $attributes[] = [
      'id' => 'productVisible',
      'position' => 0,
      'parent' => 0,
      'name' => 'Видимость продукта для фильтрации на разводных',
      'parameter' => 'visible',
      'alias' => '',
      'field_type' => 'product',
      'data_type' => 'integer',
      'filter_type' => 'checkbox',
      'filter_data' => '',
      'show_popular' => 0,
      'hidden' => 0,
      'visible' => 1,
      'eval_code' => '',
      'use_custom_items' => 0,
      'default_value' => '',
      'show_one' => 0,
      'notice' => '',
      'slider_step' => 1,
      'slider_border_range' => 0,
      'empty_missing' => 0,
      'sorting_type' => 0,
      'groups_json' => ''
    ];


    return $attributes;
  }
}
