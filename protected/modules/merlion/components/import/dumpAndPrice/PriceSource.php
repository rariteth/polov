<?php
namespace argilla\modules\merlion\components\import\dumpAndPrice;

use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\IteratorBuffer;
use argilla\modules\merlion\components\import\parameter\ParameterSource;
use argilla\modules\merlion\components\MerlionDataLoader;

class PriceSource extends AbstractImportComponent
{
  /** @var MerlionDataLoader */
  private $dataLoader;

  private $productIdList = [];

  public function init(): void
  {
    $this->dataLoader = new MerlionDataLoader();
  }

  /**
   * @param array $productIdList
   *
   * @return self
   */
  public function setProductIdList(array $productIdList): self
  {
    $this->productIdList = $productIdList;

    return $this;
  }

  public function getData(array $data)
  {
    $buffer = new IteratorBuffer($this->dataLoader->getDumpAndPrice($this->productIdList, 500), 500);
    $buffer->setCallback(function ($parameter) {
      $this->mediator->sendData($this, $parameter);
    });

    $buffer->run();
  }

}