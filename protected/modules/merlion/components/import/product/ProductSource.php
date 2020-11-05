<?php

namespace argilla\modules\merlion\components\import\product;

use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\IteratorBuffer;
use argilla\modules\merlion\components\MerlionDataLoader;

class ProductSource extends AbstractImportComponent
{
  /** @var MerlionDataLoader */
  private $dataLoader;

  private $categoryList = [];

  private $productIdList = [];

  public function init(): void
  {
    $this->dataLoader = new MerlionDataLoader();
  }

  public function setCategoryListForImport(array $categoryList)
  {
    $this->categoryList = $categoryList;
  }

  /**
   * @param array $productIdList
   *
   * @return ProductSource
   */
  public function setProductIdList(array $productIdList): ProductSource
  {
    $this->productIdList = $productIdList;

    return $this;
  }

  public function getData(array $data)
  {
    $buffer = new IteratorBuffer($this->dataLoader->getProducts($this->categoryList), 100);
    $buffer->setCallback(function ($products) {
      $this->mediator->sendData($this, $products);
    });

    $buffer->run();
  }
}