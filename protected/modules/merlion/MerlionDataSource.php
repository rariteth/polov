<?php
namespace argilla\modules\merlion;

use argilla\modules\merlion\components\MerlionProductDataLoader;
use argilla\modules\import\AbstractImportComponent;

class MerlionDataSource extends AbstractImportComponent
{
  /** @var MerlionProductDataLoader */
  private $productDataLoader;

  public function init(): void
  {
    $this->productDataLoader = new MerlionProductDataLoader(new ConfigTest(), 50);
    $this->productDataLoader->setLoadPartDataHandler(function ($data) {
      $this->mediator->sendData($this, $data);
    });
  }

  public function run()
  {
    $this->productDataLoader->getProducts(['ML020402'], 500);
  }

  public function getData(array $data)
  {
    // ни чего не делаем в этом методе, тогда управление вернется в сторку 17
    // а дальше в $this->productDataLoader->getProducts
    // и цакл будет продолжатся пока не закончатся данные
  }
}