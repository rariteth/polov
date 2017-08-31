<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use Yii, Exception, CDbCriteria;
use DaoFacet,DaoAssignment, Arr, ProcessManager, Buffer;
use YiiElasticSearch\Document;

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

  private $index = 'facet';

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

  public function testIndex()
  {
    $this->createMapping();
    $facets = Arr::indexBy($this->daoFacet->getFacets([]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $this->pm->onStart(count($facets));

    $buffer = new Buffer($this->chunkSize);
    $buffer->setOnFullEventHandler(function($data) {
      $response = $this->client->multiIndex($data);
    });

    foreach($facets as $id => $items)
    {
      $document = new Document();
      $document->setId(intval($id));
      $document->setType($this->type);
      $document->setIndex($this->index);

      $preparedItems = Arr::indexBy($items, 'param_id');

      $source = [];
      foreach($preparedItems as $item)
      {

        if( Arr::isNested($item) )
        {
          foreach($item as $value)
          {
            $source[$value['param_id']][] = intval($value['value']);
          }
        }
        else
        {
          // to-do: Преобразовывать к соответстующему типу
          $source[$item['param_id']] = intval($item['value']);
        }
      }

      $document->setSource($source);
      $buffer->add($document);
      $this->pm->onUpdate($id);
    }

    $buffer->raiseEventOnFull();

    $this->pm->onFinish();
  }

  public function indexProducts(array $productIdList = null)
  {
    try
    {
      $this->deleteMapping();
      $this->checkMapping();
      $this->index($productIdList);
    }
    catch(Exception $e)
    {
      throw $e;
    }
  }

  protected function checkMapping()
  {
    try
    {
      $mapping = $this->client->getMapping($this->index);
      // Вычисляем хешь если поменялся, то удалюяем и перестраиваем
      // Если нет то пбновляем только индекс
    }
    catch(Exception $e)
    {
      $this->createMapping();
    }
  }

  protected function createMapping()
  {
    $filterFields = $this->daoFacet->getParametersByAttributes(['visible' => 1], true);

    $properties = [];

    foreach($filterFields as $item)
    {
      $properties[$item['parameter']] = [
        'type' => empty($item['data_type']) ? 'integer' : $item['data_type']
      ];
    }

    $result = $this->client->putMapping($this->index, $this->type, $properties);
  }

  protected function deleteMapping()
  {
    $doc = new Document();
    $doc->setIndex($this->index);
    $result = $this->client->delete($doc);
  }

  protected function index(array $productIdList = null)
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
    $docIterator->setIndex($this->index);
    $docIterator->setType($this->type);

    $this->pm->onStart($docIterator->totalItemCount);

    $buffer = new Buffer($this->chunkSize);
    $buffer->setOnFullEventHandler(function($document) {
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
}