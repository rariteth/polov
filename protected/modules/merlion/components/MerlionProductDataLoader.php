<?php
namespace argilla\modules\merlion\components;

use argilla\core\buffer\Buffer;
use argilla\modules\merlion\components\MerlionApi;

class MerlionProductDataLoader
{
  private $api;

  private $buffer;

  public function __construct(ConfigInterface $config, $partDataSize)
  {
    $this->api = new MerlionApi($config);
    $this->buffer = new Buffer($partDataSize);
  }

  public function setLoadPartDataHandler(\Closure $closure)
  {
    $this->buffer->setOnFullEventHandler($closure);
  }

  public function getProducts($categoryIdList = [], $pageSize = 500)
  {
    foreach($categoryIdList as $categoryId)
    {
      foreach($this->getProductsCategoryId($categoryId, $pageSize) as $products)
      {
        $this->buffer->addList($products);
      }
    }

    $this->buffer->raiseEventOnFull();
  }

  public function getParameters(array $productIdList, $pageSize = 500): array
  {
    $allParameters = [];
    $page = 1;

    while(1) {
      $parameters = $this->api->getParametersPage($productIdList, $page, $pageSize);
      $allParameters = array_merge($allParameters, $parameters);
      if( empty($parameters) || count($parameters) < $pageSize )
      {
        break;
      }

      $page++;
    }

    return $allParameters;
  }

  private function getProductsCategoryId($categoryId, $pageSize)
  {
    $page = 1;

    while(1) {
      $products = $this->api->getProductsPage($categoryId, $page, $pageSize);
      $productIdList = $this->extractProductIdList($products);
      //$parameters = $this->getParameters($productIdList, $pageSize);
      yield $products;

      if( empty($products) || count($products) < $pageSize )
      {
        break;
      }

      $page++;
    }
  }

  private function extractProductIdList(array $products): array
  {
    return array_map(function (\argilla\modules\merlion\api\wsdlClasses\ItemsResult $itemsResult) {
      return $itemsResult->getNo();
    }, $products);
  }
}