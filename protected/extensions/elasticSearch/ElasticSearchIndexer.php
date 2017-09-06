<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;

use argilla\elasticSearch\components\ProductDocumentIterator;
use YiiElasticSearch\Document;
use argilla\elasticSearch\components\yiiElasticSearchExtended\Connection;
use Yii, Exception, CDbCriteria;
use DaoFacet, DaoAssignment, Arr, ProcessManager, Buffer;

Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.components.ProcessManager');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.Buffer');

class ElasticSearchIndexer
{
  private $chunkSize;

  /**
   * @var Connection
   */
  private $client;

  /**
   * @var DaoFacet
   */
  private $daoFacet;

  private $alias = 'facet_test';

  private $index = 'facet_current';

  private $newIndex = 'facet_new';

  private $type = 'products';

  /*
   * @var ProcessManager
   */
  private $pm;

  public function __construct($chunkSize = 1000)
  {
    $this->chunkSize = $chunkSize;
    $this->client = new Connection();
    $this->daoFacet = new DaoFacet();
    $this->pm = new ProcessManager('ESIndexer');
  }

  public function reindex()
  {
    //$this->pm->lock();
    try
    {
      if( $this->client->mappingExists($this->index) )
      {
        $this->createMapping($this->newIndex);
        $this->index([], $this->newIndex);
        $this->checkoutAlias($this->index, $this->newIndex, $this->alias);
        $this->deleteIndex($this->index);
        $this->copyIndex($this->newIndex, $this->index);
        $this->checkoutAlias($this->newIndex, $this->index, $this->alias);
        $this->deleteIndex($this->newIndex);
      }
      else
      {
        $this->firstIndex();
      }
    }
    catch(Exception $e)
    {
      //$this->pm->unlock();
      throw $e;
    }
    //$this->pm->unlock();
  }

  public function indexProducts(array $productIdList = null)
  {
    try
    {
      $this->deleteIndex($this->index);
      $this->checkMapping($this->index);
      $this->index($productIdList, $this->index);
    }
    catch(Exception $e)
    {
      throw $e;
    }
  }

  public function firstIndex()
  {
    $this->createMapping($this->index);
    $this->index([], $this->index);
    $this->setAlias($this->index, $this->alias);
  }

  protected function checkMapping($index)
  {
    try
    {
      $mapping = $this->client->getMapping($index);
      // Вычисляем хешь если поменялся, то удалюяем и перестраиваем
      // Если нет то пбновляем только индекс
    }
    catch(Exception $e)
    {
      $this->createMapping($index);
    }
  }

  protected function createMapping($index)
  {
    $filterFields = $this->daoFacet->getParametersByAttributes(['visible' => 1], true);

    $properties = [];

    foreach($filterFields as $item)
    {
      $properties[$item['parameter']] = [
        'type' => empty($item['data_type']) ? 'integer' : $item['data_type']
      ];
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
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);

    if( $exceptionIdList = $this->getExceptionIdList() )
      $criteria->addNotInCondition('id', $exceptionIdList);

    if( !empty($productIdList) )
      $criteria->addInCondition('id', $productIdList);

    $docIterator = new ProductDocumentIterator($criteria);
    $filterFields = $this->daoFacet->getParametersByAttributes(['visible' => 1], true);
    $docIterator->setDocumentFields($filterFields);
    $docIterator->setIndex($index);
    $docIterator->setType($this->type);

    $this->pm->onStart($docIterator->totalItemCount);

    $buffer = new Buffer($this->chunkSize);
    $buffer->setOnFullEventHandler(function ($document)
    {
      $response = $this->client->multiIndex($document);
    });

    /**
     * @var Document $document
     */
    foreach($docIterator as $document)
    {
      $buffer->add($document);
      $this->pm->onUpdate($document->getId());
    }

    $buffer->raiseEventOnFull();
    $this->pm->onFinish();
  }

  protected function calcMappingHash($mappingData)
  {
  }

  /** Исключаем продукты с выключенной видимостью в разделах */
  protected function getExceptionIdList()
  {
    $daoAssignment = new DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 0);

    return array_keys(Arr::indexBy($daoAssignment->getAssignmentsRaw($criteria), 'product_id'));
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

  protected function copyIndex($indexFrom, $indexTo)
  {
    $this->createMapping($indexTo);
    $this->client->reindex($indexFrom, $indexTo);
  }
}