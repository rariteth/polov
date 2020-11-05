<?php

namespace argilla\modules\merlion\tests;

use argilla\modules\merlion\components\MerlionApi;
use argilla\modules\merlion\ConfigTest;
use PHPUnit\Framework\TestCase;

class MerlionApiTest extends TestCase
{
  /**
   * @var MerlionApi
   */
  private $merlionApi;

  public function setUp()/* The :void return type declaration that should be here would cause a BC issue */
  {
    $this->merlionApi = new MerlionApi(new ConfigTest());

    //$this->merlionApi->getProductsPage()


    /*    $merlion = new argilla\modules\merlion\MerlionApi();
        $products = $merlion->getProducts("ML020402");
        $productIdList = array_map(function (\argilla\modules\merlion\api\wsdlClasses\ItemsResult $itemsResult) {
          return $itemsResult->getNo();
        }, $products);
        $parameters = $merlion->getParameters($productIdList);
        $remainders = $merlion->getRemainders($productIdList);
        $images = $merlion->getImages($productIdList);
        die();*/

  }

  public function testGetCatalog()
  {
    //$catalog = $this->merlionApi->getCatalog("");
    //$products = $this->merlionApi->getProducts("ML020402");

    $products = $this->merlionApi->getProducts("ML020402", 0, 5000);

    $productIdList = array_map(function (\argilla\modules\merlion\api\wsdlClasses\ItemsResult $itemsResult) {
      return $itemsResult->getNo();
    }, $products);

    //$parameters = $this->merlionApi->getParametersPage($productIdList, 1 , 500);
    $images = $this->merlionApi->getImages($productIdList);
    $this->assertTrue(false);
  }
}
