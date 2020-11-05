<?php
namespace argilla\modules\merlion\components\import\dumpAndPrice;

use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\product\ProductCommandGenerator;
use argilla\modules\import\components\product\UpdateGenerator;
use argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult;
use argilla\modules\merlion\components\import\product\components\DtoProductFactory;

class PriceDataConverter extends AbstractImportComponent
{
  /** @var ProductCommandGenerator */
  private $productCommandGenerator;


  public function init(): void
  {
    $this->productCommandGenerator = new ProductCommandGenerator(new DtoProductFactory());
    $this->productCommandGenerator->setInsertHandler(new UpdateGenerator());
  }

  /**
   * @param ItemsAvailResult[] $data
   */
  public function getData(array $data)
  {
/*    $e = 4;

    $convertedData = [];
    foreach($data as $datum)
    {
      $this->productCommandGenerator->createCommandList()
      $price = $datum->getPriceClientRUB_RG(); // розничная цена для рениона
    }

    $this->mediator->sendData($data);*/
  }

}