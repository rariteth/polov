<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\parameter\handler;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\import\parameter\handler\component\ParameterBuilder;
use argilla\import\parameter\handler\component\ParameterStorage;
use argilla\import\component\IHandler;
use argilla\core\command\ICommand;
use argilla\import\parameter\command\ParameterCommandFactory;
use argilla\import\parameter\dto\JsonDto;
use argilla\core\reader\Bundle;
use ArrayIterator;

class ParameterHandler implements IHandler
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  /**
   * @var ParameterCommandFactory
   */
  private $commandFactory;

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

    $commands = [];
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();
    foreach($items as $item)
    {
      $commands = array_merge($commands, $factory->createParameterCommands($item));
    }

    $commands = array_merge($this->createWriterActionsParameterNameAndValue($factory->getUsedParameterNameList()), $commands);

    return $commands;
  }

  private function createProductIdList(Bundle $bundle)
  {
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();

    $productIdList = [];
    foreach($items as $item)
    {
      $productIdList[$item->merged->oboima_id] = $item->merged->oboima_id;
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
    $newParameterNameList = [];
    $newParameterVariantList = [];

    /**
     * @var ParameterName[] $list
     */
    foreach($parameterNameList as $item)
    {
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

    $commands[] = $this->commandFactory->createInsertParameterName(new ArrayIterator($newParameterNameList));
    $commands[] = $this->commandFactory->createInsertParameterVariant(new ArrayIterator($newParameterVariantList));

    return $commands;
  }
}