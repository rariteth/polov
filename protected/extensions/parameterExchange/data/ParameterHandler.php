<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\parameterExchange\data;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\parameterExchange\writer\ParameterWriterAction;
use argilla\ext\reader\Bundle;

class ParameterHandler implements IHandler
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  public function __construct()
  {
    $this->storage = new ParameterStorage();
  }

  /**
   * @param Bundle $bundle
   *
   * @return IActionScope[]
   * @throws \argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException
   */
  public function handleBundle(Bundle $bundle)
  {
    $productIdList = $this->createProductIdList($bundle);
    $this->storage->fillParameters($productIdList);
    $factory = new ParameterWriterActionFactory($this->storage);

    $actions = [];
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();
    foreach($items as $item)
    {
      $actions = array_merge($actions, $factory->createParameterWriterActions($item));
    }

    $actions = array_merge($this->createWriterActionsParameterNameAndValue($factory->getUsedParameterNameList()), $actions);

    return array_filter($actions, function (IActionScope $action) {
      return !$action->isEmpty();
    });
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
   * @return IActionScope[]
   */
  private function createWriterActionsParameterNameAndValue(array $parameterNameList)
  {
    $actions = [];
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

    $parameterWriter = new ActionScope(ActionScope::TYPE_INSERT, ParameterWriterAction::class);
    foreach($newParameterNameList as $newParamName)
    {
      $parameterWriter->addItem($newParamName);
    }

    $actions[] = $parameterWriter;

    $parameterWriter = new ActionScope(ActionScope::TYPE_INSERT, ParameterWriterAction::class);
    foreach($newParameterVariantList as $newVariant)
    {
      $parameterWriter->addItem($newVariant);
    }

    $actions[] = $parameterWriter;

    return $actions;
  }
}