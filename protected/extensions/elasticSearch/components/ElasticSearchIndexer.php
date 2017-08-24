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
use DaoFacet;

Yii::import('frontend.share.components.dao.*');

class ElasticSearchIndexer
{
  private $chunkSize;

  /**
   * @var ClientBuilder
   */
  private $client;

  /**
   * @var DaoFacet
   */
  private $daoFacet;

  private $index = 'facet';

  private $type = 'products';

  public function __construct($chunkSize = 25000)
  {
    $this->chunkSize = $chunkSize;
    $clientBuilder = ClientBuilder::create();
    $clientBuilder->setHosts(['127.0.0.1:9200']);
    $this->client = $clientBuilder->build();
    $this->daoFacet = new DaoFacet();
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
      $mappings = $this->client->indices()->getMapping(['index' => $this->index, 'type' => $this->type]);
    }
    catch(Missing404Exception $e)
    {
      $this->createMapping();
    }
  }

  protected function createMapping()
  {

    $params = [
      'index' => 'facet',
      'body' => [
        'mappings' => [
          'products' => [
            '_source' => [
              'enabled' => true
            ],
            'properties' => [
              'first_name' => [
                'type' => 'string',
                'analyzer' => 'standard'
              ],
              'age' => [
                'type' => 'integer'
              ]
            ]
          ]
        ]
      ]
    ];

    $result = $this->client->indices()->putMapping($params);
   return;


    $data = $this->daoFacet->getParametersByAttributes(['visible' => 1]);

    $properties = [];

    foreach($data as $item)
    {
      if( empty($item['data_type']) )
        continue;

      $properties[$item['parameter']] = [
        'type' => $item['data_type']
      ];
    }

    $params = [
      'index' => $this->index,
      'body' => [
        'mappings' => [
          $this->type => [
            '_source' => [
              'enabled' => true
            ],
            'properties' => $properties
          ]
        ]
      ]
    ];

    $this->client->indices()->putMapping($params);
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