<?php
namespace argilla\modules\merlion;

use argilla\core\reader\Bundle;
use argilla\import\product\handler\ProductIdManager;
use argilla\modules\import\AbstractImportComponent;
use argilla\modules\import\components\product\InsertGenerator;
use argilla\modules\import\components\product\ProductCommandGenerator;
use argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesResult;
use argilla\modules\merlion\components\import\product\components\DtoProductFactory;
use argilla\modules\merlion\components\data\ParameterContainer;
use argilla\modules\merlion\components\data\ParameterHandler;
use argilla\modules\merlion\components\data\ProductDataContainer;
use argilla\modules\merlion\components\data\StructureHandler;

class DataConverter extends AbstractImportComponent
{
  /** @var ProductCommandGenerator */
  private $productCommandGenerator;

  /** @var StructureHandler */
  private $structureGenerator;

  /** @var ParameterHandler */
  private $parameterGenerator;

  public function init(): void
  {
    $this->productCommandGenerator = new ProductCommandGenerator( new DtoProductFactory());
    $this->productCommandGenerator->setInsertHandler(new InsertGenerator());
    $this->structureGenerator = new StructureHandler();
    $this->parameterGenerator = new ParameterHandler();
  }

  public function getData(array $data)
  {
    $commands = $this->productCommandGenerator->createCommandList($data);

    $bundle = new Bundle();
    $bundle->setItems($data);

    //$this->mergeCommands($commands, $this->structureGenerator->createCommandList($bundle));



    $this->mergeCommands($commands, $this->parameterGenerator->createCommandList($this->createParametersBundle($data)));

    $this->mediator->sendData($this, $commands);
  }

  private function createParametersBundle($data): Bundle
  {
    /** @var ProductDataContainer[] $data */
    $bundle = new Bundle();

    $productIdManager = new ProductIdManager();
    $productIdManager->setIdList(array_map(function (ProductDataContainer $container){
      return $container->getId();
    }, $data));

    $idList = $productIdManager->getIdListByFieldIndex();

    foreach($data as $datum)
    {
      if( !isset($idList[$datum->getId()]) )
        continue;

      if( !$datum->getParameters() )
        continue;

      $productId = $idList[$datum->getId()];
      foreach($datum->getParameters() as $parameter)
      {
        /** @var ItemsPropertiesResult $parameter */
        $parameterContainer = new ParameterContainer($parameter->getPropertyName(), $parameter->getValue(), $productId);
        $parameterContainer->setSyncId('merlion-'.$parameter->getPropertyID());
        $bundle->addItem($parameterContainer);
      }
    }

    return $bundle;
  }

  private function mergeCommands(&$commands, $newCommands)
  {
    foreach($newCommands as $command)
      array_push($commands, $command);
  }
}