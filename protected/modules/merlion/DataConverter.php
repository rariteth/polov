<?php
namespace argilla\modules\merlion;

use argilla\catalog\dto\Product;
use argilla\modules\import\AbstractImportComponent;
use argilla\modules\merlion\api\wsdlClasses\ItemsResult;

class DataConverter extends AbstractImportComponent
{
  /** @var ProductHandler */
  private $productHandler;

  public function init(): void
  {
    $this->productHandler = new ProductHandler(new DtoProductFactory());
  }

  public function getData(array $data)
  {
    $commands = $this->productHandler->createCommandList($data);
    $this->mediator->sendData($this, $commands);
  }
}