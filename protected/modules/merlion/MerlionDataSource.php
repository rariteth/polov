<?php
namespace argilla\modules\merlion;

use argilla\modules\merlion\components\MerlionDataLoader;
use argilla\modules\import\AbstractImportComponent;

class MerlionDataSource extends AbstractImportComponent
{
  /** @var MerlionDataLoader */
  private $dataLoader;

  private $categoryList = [];

  public function init(): void
  {
    $this->dataLoader = new MerlionDataLoader();
  }

  public function setCategoryListForImport(array $categoryList)
  {
    $this->categoryList = $categoryList;
  }

  public function run()
  {
    $products = iterator_to_array($this->dataLoader->getProducts($this->categoryList, 10));
    $productIdList = $this->dataLoader->extractProductIdList($products);
    //$parameter = iterator_to_array($this->dataLoader->getParameters($productIdList));

    //$test = test;


    //$image = iterator_to_array($this->dataLoader->getImages($productIdList));

    $e = 4;
/*    foreach($this->dataLoader->getProducts($this->categoryList, 100) as $product)
    {
      $test = $product;
      $parameter = iterator_to_array($this->dataLoader->getParameters([$product->getNo()]));
      $image = iterator_to_array($this->dataLoader->getImages([$product->getNo()]));
      $e = 4;
    }*/
  }

  public function getData(array $data)
  {

    $this->mediator->sendData($this, $data);
    // ни чего не делаем в этом методе, тогда управление вернется в сторку 17
    // а дальше в $this->dataLoader->getProducts
    // и цакл будет продолжатся пока не закончатся данные
  }
}