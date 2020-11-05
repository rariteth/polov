<?php

namespace argilla\modules\merlion\tests\components;

use argilla\modules\merlion\api\wsdlClasses\ItemsResult;
use argilla\modules\merlion\components\MerlionApi;
use argilla\modules\merlion\components\MerlionDataLoader;
use PHPUnit\Framework\TestCase;

class MerlionProductDataLoaderTest extends TestCase
{
  private $maxDataSize;


  public function testGetParameters()
  {

  }

  public function testGetProducts()
  {
    $dataLoader = new MerlionDataLoader(new TestConfig(), 10);
    $reflectionProperty = new \ReflectionProperty($dataLoader, 'api');
    $reflectionProperty->setAccessible(true);
    $reflectionProperty->setValue($dataLoader, $this->getMockMerlionApi());

    $reflectionMethod = new \ReflectionMethod($dataLoader, 'getProductsByCategoryId');
    $reflectionMethod->setAccessible(true);

    $this->maxDataSize = 36;
    //вызов getProductsByCategoryId
    $resultGenerator = $reflectionMethod->invokeArgs($dataLoader, ['testCategory', 10]);
    $resultData = iterator_to_array($resultGenerator);
    $this->assertCount($this->maxDataSize, $resultData);

    $this->maxDataSize = 9;
    $resultGenerator = $reflectionMethod->invokeArgs($dataLoader, ['testCategory', 10]);
    $resultData = iterator_to_array($resultGenerator);
    $this->assertCount($this->maxDataSize, $resultData);

    $this->maxDataSize = 20;
    $resultGenerator = $reflectionMethod->invokeArgs($dataLoader, ['testCategory', 10]);
    $resultData = iterator_to_array($resultGenerator);
    $this->assertCount($this->maxDataSize, $resultData);

    $this->maxDataSize = 10;
    $resultGenerator = $reflectionMethod->invokeArgs($dataLoader, ['testCategory', 10]);
    $resultData = iterator_to_array($resultGenerator);
    $this->assertCount($this->maxDataSize, $resultData);
  }

  private function getMockMerlionApi()
  {
    $merlionApi = $this->getMockBuilder(MerlionApi::class)
      ->disableOriginalConstructor()
      ->setMethods(['getProductsPage', 'getParametersPage'])
      ->getMock();

    $merlionApi->method('getProductsPage')->willReturnCallback(
      function ($categoryId, $page, $pageSize, $lastModified = null) {
        return $this->productPageDataGenerator($page, $pageSize, $this->maxDataSize);
      }
    );

    $merlionApi->method('getParametersPage')->willReturn([]);

    return $merlionApi;
  }

  private function productPageDataGenerator($page, $pageSize, $maxDataSize)
  {
    $startWithZero = false;

    if( !$startWithZero && $page > 0  )
      $page = $page - 1;

    $offset = $page * $pageSize;

    if($offset >= $maxDataSize)
      return [];

    $diff = $maxDataSize - $offset;

    $dataCount = $diff < $pageSize ? $diff : $pageSize;


    $start = $offset + 1;
    $end = $start + $dataCount - 1;

    $data = array_map(function ($index) {
      $item = new ItemsResult();
      $item->setNo($index);
      $item->setName('item '.$index);
      return $item;
    }, range($start, $end));

    return $data;
  }
}
