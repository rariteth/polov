<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\elasticSearch\common\components;

use argilla\core\process\ProgressProcess;
use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use YiiElasticSearch\Document;
use argilla\elasticSearch\common\components\yiiElasticSearchExtended\Connection;
use argilla\core\buffer\Buffer;
use Yii, Exception;
use Arr;

final class ElasticIndexer
{
  /** @var string */
  protected $indexAlias;

  /** @var string */
  protected $indexType;

  /**
   * @var Connection
   */
  protected $client;

  /** @var DocumentIteratorInterface */
  protected $documentIterator;

  protected $chunkSize = 1000;

  /** @var string  */
  protected $processName;

  /** @var ProgressProcess */
  protected $process;

  /** @var array */
  protected $mapping = [];

  /** @var array */
  protected $mappingAttributes = [];

  protected $settings = [];

  public function __construct($indexAlias, $indexType)
  {
    $this->indexAlias = ESHelper::getIndexPrefix().$indexAlias;
    $this->processName = ESHelper::getProcessName($this->indexAlias);
    $this->indexType = $indexType;
    $this->client = Yii::app()->esConnection ?? new Connection();
  }

  public function setChunkSize($chunkSize)
  {
    $this->chunkSize = $chunkSize;
  }

  public function setMapping(array $mapping)
  {
    $this->mapping = $mapping;
  }

  /**
   * Зазает атрибуты по которыс будет построин mapping
   * @param array $mappingAttributes
   */
  public function setMappingAttributes(array $mappingAttributes)
  {
    $this->mappingAttributes = $mappingAttributes;
  }

  public function setSettings($settings)
  {
    $this->settings = $settings;
  }

  public function setDocumentIterator(DocumentIteratorInterface $documentIterator)
  {
    $this->documentIterator = $documentIterator;
  }

  /**
   * @throws \ReflectionException
   */
  public function reindex()
  {
    $this->process = ProgressProcess::getInstance($this->processName);
    $this->process->setDescription('Обновления индекса фасетов в ElasticSearch');
    $this->process->setFlushSize(50);

    try
    {
      $newIndex = ESHelper::createUniqueIndex();

      if( $this->client->mappingExists($this->indexAlias) )
      {
        $data = $this->client->getIndexByAlias($this->indexAlias);
        $oldIndex = key($data);
        $this->createMapping($newIndex);
        $this->index($newIndex);
        $this->checkoutAlias($oldIndex, $newIndex, $this->indexAlias);
        $this->deleteIndex($oldIndex);
      }
      else
      {
        $this->firstIndex($newIndex);
      }
    }
    catch(Exception $exception)
    {
      throw $exception;
    }
  }

  protected function firstIndex($index)
  {
    $this->createMapping($index);
    $this->index($index);
    $this->setAlias($index, $this->indexAlias);
  }

  protected function createMapping($index)
  {
    foreach($this->mappingAttributes as $item)
    {
      $this->mapping[$item['parameter']]['type'] = empty($item['data_type']) ? 'integer' : $item['data_type'];

      if( $item['data_type'] === "string" )
      {
        //$properties[$item['parameter']]['fielddata'] = true;
        $this->mapping[$item['parameter']]['index'] = "not_analyzed";
        $this->mapping[$item['parameter']]['type'] = "keyword";
      }
    }

   $this->client->putMapping($index, $this->indexType, $this->mapping, $this->settings);
  }

  protected function deleteIndex($index)
  {
    if( $this->client->mappingExists($index) )
    {
      $doc = new Document();
      $doc->setIndex($index);
      $this->client->delete($doc);
    }
  }

  protected function index($index)
  {
    $this->process->start('Индексация данных');
    $this->process->setProgressMaxValue($this->documentIterator->count());

    $buffer = new Buffer($this->chunkSize);
    $buffer->setOnFullEventHandler(function ($document) {
      $this->client->multiIndex($document);
    });

    /**
     * @var Document|null $document
     */
    foreach($this->documentIterator as $document)
    {
      // $document может быть null, если при определеных условиях
      if( !$document )
        continue;

      $document->setIndex($index);
      $document->setType($this->indexType);
      $buffer->add($document);
      $this->process->increaseProgress();
    }

    $buffer->raiseEventOnFull();
    $this->process->finish('Индексация завершена');
  }

  protected function setAlias($index, $alias)
  {
    $this->client->aliases([
      'add' => ['index' => $index, 'alias' => $alias],
    ]);
  }

  protected function checkoutAlias($indexOld, $indexNew, $alias)
  {
    $this->client->aliases([
      ['remove' => ['index' => $indexOld, 'alias' => $alias]],
      ['add' => ['index' => $indexNew, 'alias' => $alias]],
    ]);
  }
}
