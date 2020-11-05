<?php

namespace argilla\modules\merlion\components\import\parameter\components;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\import\parameter\handler\component\ParameterStorage;
use argilla\import\component\IHandler;
use argilla\core\command\ICommand;
use argilla\import\parameter\command\ParameterCommandFactory;
use argilla\import\parameter\dto\JsonDto;
use argilla\core\reader\Bundle;
use argilla\import\parameter\repository\ProductParameterRepository;
use argilla\modules\merlion\components\data\ParameterContainer;
use ArrayIterator;

class ParameterCommandGenerator implements IHandler
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  /**
   * @var ParameterCommandFactory
   */
  private $commandFactory;

  private $group;

  public function __construct()
  {
    $this->storage = new ParameterStorage();
    $this->commandFactory = new ParameterCommandFactory();
  }

  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   * @throws \argilla\import\parameter\exception\ChangeParameterNameTypeException
   */
  public function createCommandList(Bundle $bundle)
  {
    $productIdList = $this->createProductIdList($bundle);
    $this->storage->fillParameters($productIdList);
    $factory = new ParameterBuilder($this->storage);
    if( $this->group )
      $factory->setForcedParameterGroupId($this->group->id);

    $commands = [];

    $items = $this->groupParametersByProductId($bundle->getItems());
    foreach($items as $productId => $itemList)
    {
      /* @var ParameterContainer[] $itemList*/
      $commands = array_merge($commands, $factory->createParameterCommands($productId, $itemList));
    }

    $commands = array_merge($this->createWriterActionsParameterNameAndValue($factory->getUsedParameterNameList()), $commands);

    return $commands;
  }

  /**
   * @param ParameterContainer[] $items
   *
   * @return array
   */
  private function groupParametersByProductId($items): array
  {
    $groupedItems = [];

    foreach($items as $item)
    {
      $groupedItems[$item->getProductId()][] = $item;
    }

    return $groupedItems;
  }

  private function createProductIdList(Bundle $bundle)
  {
    /**
     * @var ParameterContainer[] $items
     */
    $items = $bundle->getItems();

    $productIdList = [];
    foreach($items as $item)
    {
      $productIdList[$item->getProductId()] = $item->getProductId();
    }

    return $productIdList;
  }

  /**
   * @param Parameter[] $parameterNameList
   *
   * @return ICommand[]
   */
  private function createWriterActionsParameterNameAndValue(array $parameterNameList)
  {
    $commands = [];
    $newParameterGroupList = [];
    $newParameterNameList = [];
    $newParameterVariantList = [];

    /**
     * @var ParameterName[] $list
     */
    foreach($parameterNameList as $item)
    {
      if( !empty($item->group) )
      {
        if( is_null($item->group->id) )
          $newParameterGroupList[$item->group->syncId] = $item->group;
      }

      if( empty($item->id) )
      {
        $newParameterNameList[$item->syncId] = $item;
      }

      foreach($item->variants as $variant)
      {
        if( empty($variant->id) )
        {
          $newParameterVariantList[$item->syncId.$variant->name] = $variant;
        }
      }
    }

    $commands[] = $this->commandFactory->createInsertParameterGroup(new ArrayIterator($newParameterGroupList));
    $commands[] = $this->commandFactory->createInsertParameterName(new ArrayIterator($newParameterNameList));
    $commands[] = $this->commandFactory->createInsertParameterVariant(new ArrayIterator($newParameterVariantList));

    return $commands;
  }
}