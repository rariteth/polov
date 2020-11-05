<?php

namespace argilla\modules\merlion\components\import\product;

use argilla\core\reader\Bundle;
use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\product\InsertGenerator;
use argilla\modules\import\components\product\ProductCommandGenerator;
use argilla\modules\merlion\api\wsdlClasses\ItemsAvailResult;
use argilla\modules\merlion\api\wsdlClasses\ItemsResult;
use argilla\modules\merlion\components\import\product\components\DtoProductFactory;
use argilla\modules\merlion\components\import\product\components\StructureCommandGenerator;
use argilla\modules\merlion\components\import\SyncIdConverter;
use argilla\modules\merlion\components\MerlionDataLoader;

class ProductDataConverter extends AbstractImportComponent
{
  /** @var ProductCommandGenerator */
  private $productCommandGenerator;

  /** @var StructureCommandGenerator */
  private $structureGenerator;

  protected $structureCollator;

  /** @var DtoProductFactory */
  protected $tdoProductFactory;

  /** @var MerlionDataLoader*/
  protected $dataLoader;

  public function init(): void
  {
    $this->tdoProductFactory = new DtoProductFactory();
    $this->productCommandGenerator = new ProductCommandGenerator($this->tdoProductFactory);
    $this->productCommandGenerator->setInsertHandler(new InsertGenerator());
    $this->structureGenerator = new StructureCommandGenerator();
    $this->dataLoader = new MerlionDataLoader();
  }

  public function getData(array $data)
  {
    if( $this->structureCollator )
      $this->structureCollator->collate($data);

    $this->setPrices($data);

    $commands = $this->productCommandGenerator->createCommandList($data);

    $this->mergeCommands($commands, $this->structureGenerator->createCommandList($this->createStructureData($data)));

    $this->mediator->sendData($this, $commands);
  }

  /**
   * @param mixed $structureCollator
   *
   * @return ProductDataConverter
   */
  public function setStructureCollator($structureCollator)
  {
    $this->structureCollator = $structureCollator;

    return $this;
  }

  protected function setPrices(array $data)
  {
    $productIdList = array_map(function (ItemsResult $item){
      return $item->getNo();
    }, $data);

    $priceList = [];
    /** @var ItemsAvailResult $item */
    foreach($this->dataLoader->getDumpAndPrice($productIdList) as $item)
    {
      $priceList[$item->getNo()] = $item->getPriceClientRUB_RG();
    }

    $this->tdoProductFactory->setPriceList($priceList);
  }

  private function createStructureData($data): Bundle
  {
    $bundle = new Bundle();

    array_map(function (ItemsResult $item) use($bundle) {
      $itemData = [
        'syncId' => SyncIdConverter::getSyncId($item->getNo()),
        'category' => $item->getBrand(),
        'type' => $item->getGroupName3(),
        'section' => $item->getGroupName2(),
        'partition' => $item->getGroupName1()
      ];

      $bundle->addItem($itemData);
    }, $data);

    return $bundle;
  }

  private function mergeCommands(&$commands, $newCommands)
  {
    foreach($newCommands as $command)
      array_push($commands, $command);
  }
}