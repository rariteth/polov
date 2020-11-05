<?php

namespace argilla\modules\merlion\components\import\image;

use argilla\core\reader\Bundle;
use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\productImage\ProductImageCommandGenerator;
use argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult;
use argilla\modules\merlion\components\import\SyncIdConverter;

class ImageDataConverter extends AbstractImportComponent
{
  /** @var ProductImageCommandGenerator */
  private $imageCommandGenerator;

  public function init(): void
  {
    $this->imageCommandGenerator = new ProductImageCommandGenerator();
    $this->imageCommandGenerator->setImageHandlerConfig(ImageConfigFactory::create());
  }

  public function getData(array $data)
  {
    $imageData = $this->convertData($data);

    $bundle = new Bundle();
    $bundle->setItems($imageData);

    $this->mediator->sendData($this, $this->imageCommandGenerator->createCommandList($bundle));
  }

  private function convertData($data)
  {
    $imageData = [];

    /** @var ItemsImagesResult $item */
    foreach($data as $item)
    {

      $productSyncId = SyncIdConverter::getSyncId($item->getNo());

      //$imageData[] = [$productSyncId, $item->getFileName()];
      $imageData[$productSyncId][$item->getFileName()] = $item->getFileName();
    }

    $convertedData = [];

    foreach($imageData as $key => $items)
    {
      $convertedData[] = [$key, implode(',', $items)];
    }

    return $convertedData;
  }
}