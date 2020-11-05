<?php

namespace argilla\modules\merlion\components\import\parameter;

use argilla\catalog\dto\ParameterGroup;
use argilla\core\reader\Bundle;
use argilla\import\product\handler\ProductIdManager;
use argilla\modules\import\AbstractImportComponent;
use argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult;
use argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesSectionsResult;
use argilla\modules\merlion\components\data\ParameterContainer;
use argilla\modules\merlion\components\data\ProductDataContainer;
use argilla\modules\merlion\components\import\parameter\components\ParameterCommandGenerator;
use argilla\modules\merlion\components\import\SyncIdConverter;

class ParameterDataConverter extends AbstractImportComponent
{
  /** @var ParameterCommandGenerator */
  private $parameterGenerator;

  private $merlionPropertyGroupList;

  public function init(): void
  {
    $this->parameterGenerator = new ParameterCommandGenerator();
  }

  public function getData(array $data)
  {
    $bundle = $this->createParametersBundle($data);
    $commands = $this->parameterGenerator->createCommandList($bundle);
    $this->mediator->sendData($this, $commands);
  }

  /**
   * @param ItemsPropertiesSectionsResult[] $merlionPropertyGroupList
   *
   * @return ParameterDataConverter
   */
  public function setMerlionPropertyGroupList($merlionPropertyGroupList)
  {
    foreach($merlionPropertyGroupList as $item)
    {
      $this->merlionPropertyGroupList[$item->getId()] = $item->getName();
    }

    return $this;
  }

  private function createParametersBundle($data): Bundle
  {
    /** @var ItemsPropertiesResult[] $data */
    $bundle = new Bundle();

    $productIdManager = new ProductIdManager();
    $productIdManager->setIdList(array_map(function (ItemsPropertiesResult $item){
      return SyncIdConverter::getSyncId($item->getNo());
    }, $data));

    $idList = $productIdManager->getIdListByFieldIndex();

    foreach($data as $datum)
    {
      $productSyncId = SyncIdConverter::getSyncId($datum->getNo());

      if( !isset($idList[$productSyncId]) )
        continue;

      $productId = $idList[$productSyncId];

      $parameterValueWithMeasure = $datum->getMeasure_Name() ? $datum->getValue().' '.$datum->getMeasure_Name() : $datum->getValue();

      $parameterContainer = new ParameterContainer($datum->getPropertyName(), $parameterValueWithMeasure, $productId);
      $parameterContainer->setSyncId(SyncIdConverter::getSyncId($datum->getPropertyID()));

      $parameterGroup = new ParameterGroup();
      $parameterGroup->syncId = SyncIdConverter::getSyncId($datum->getSection_Id());
      $parameterGroup->name = $this->merlionPropertyGroupList[$datum->getSection_Id()];
      $parameterContainer->setGroup($parameterGroup);
      $bundle->addItem($parameterContainer);
    }

    return $bundle;
  }

}