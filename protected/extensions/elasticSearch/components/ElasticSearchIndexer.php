<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use Elasticsearch\ClientBuilder;
use Elasticsearch\Common\Exceptions\Missing404Exception;
use Elasticsearch\Common\Exceptions\NoNodesAvailableException;
use Yii, Exception;
use DaoFacet, Arr, ProcessManager, Buffer;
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

  private $index = 'facet_bulk';

  private $type = 'products';

  /*
   * @var ProcessManager
   */
  private $pm;

  public function __construct($chunkSize = 25000)
  {
    $this->chunkSize = $chunkSize;
    /*    $clientBuilder = ClientBuilder::create();
        $clientBuilder->setHosts(['127.0.0.1:9200']);
        $this->client = $clientBuilder->build();*/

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
      $e = $this->client->getMapping('sports');
    }
    catch(Exception $e)
    {
      $this->createMapping();
    }
  }

  protected function createMapping()
  {
    $data = $this->daoFacet->getParametersByAttributes(['visible' => 1]);

    $properties = [];

    foreach($data as $item)
    {
      $properties[$item['parameter']] = [
        'type' => empty($item['data_type']) ? 'integer' : $item['data_type']
      ];
    }

    $result = $this->client->putMapping($this->index, $this->type, $properties);
  }

  protected function deleteMapping()
  {
  }

  protected function index(array $productIdList = null, array $attributes = [])
  {
    $propertyList = BFacetedParameter::model()->getProperties();
    $parameterList = BFacetedParameter::model()->getParameters();

    if( !empty($attributes) )
    {
      $attributes = Arr::createWithSameKeys($attributes);
      foreach($propertyList as $key => $item)
      {
        if( !isset($attributes[$item]) )
          unset($propertyList[$key]);
      }

      foreach($parameterList as $key => $item)
      {
        if( !isset($attributes[$item]) )
          unset($parameterList[$key]);
      }
    }

    $this->indexByAttributes($productIdList, $propertyList, $parameterList);
  }

  protected function indexByAttributes(array $productIdList = null, $propertyList, $parameterList)
  {
    $iterator = new ElasticSearchDocumentIterator($propertyList, $this->chunkSize, $productIdList);

    foreach($iterator as $document)
    {
      $result = $this->elasticSearch->index($document);
    }

    /**
     * @var FacetPropertyIterator $facetPropertyIterator
     */
    /*    $facetPropertyIterator = new $this->classFacetPropertyIterator($propertyList, $this->chunkSize, $productIdList);
        $this->indexIterator($facetPropertyIterator);
        $this->indexIterator(new FacetModificationPropertyIterator($propertyList, $this->chunkSize, $productIdList));

        $this->indexIterator(new FacetParameterIterator($parameterList, $this->chunkSize, $productIdList));
        $this->indexIterator(new FacetOfferIterator($parameterList, $this->chunkSize, $productIdList));*/
  }

  protected function indexIterator(SqlIterator $iterator)
  {
    /*    foreach($iterator as $attributes)
        {
          foreach($attributes as $attribute)
          {
            if( empty($attribute) )
              return;

            $this->e

            $this->manyRecordInserter->addAttributes($attribute);
          }

          $this->manyRecordInserter->save();
        }*/
  }
}