<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\parameterExchange\data;

use argilla\catalog\dto\ParameterName;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\parameterExchange\writer\ParameterWriter;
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
   * @return IWriteAction[]
   * @throws \argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException
   */
  public function handleBundle(Bundle $bundle)
  {
    $productIdList = $this->createProductIdList($bundle);
    $this->storage->fillParameters($productIdList);
    //$parameterNameListAll = [];

    $actions = [];
    /**
     * @var JsonDto[] $items
     */
    $items = $bundle->getItems();
    foreach($items as $item)
    {
      $actions = array_merge($actions, $this->createWriterActions($item));
      //$productId = $item->oboima->oboima_id;
/*      $parameterNameList = $this->getParameterNameList($item, $productId);
      $parameterNameListAll[] = $parameterNameList;*/
    }

    $this->setWriterActionsParameterNameAndValue($actions, $parameterNameList);

    return $actions;
  //  return $this->createWriterActions($parameterNameListAll);
  }

  /**
   * @param $item
   *
   * @return IWriteAction[]
   * @throws \argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException
   */
  private function createWriterActions($item)
  {
    $factory = new ParameterWriterActionFactory($this->storage);
    $actions = $factory->createParameterWriterActions($item);

    return array_filter($actions, function (IWriteAction $action) {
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
   * @param JsonDto $item
   * @param $productId
   *
   * @return ParameterName[]
   * @throws \argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException
   */
  private function getParameterNameList($item, $productId)
  {
    $parameterNameList = [];

    if( isset($item->merged->room) )
      $parameterNameList[] = $this->createParameterName($item->merged->room, 'room', $productId);

    //if( isset($item->merged->images_inter) )
      //$parameterNameList[] = $this->createParameterName($item->merged->images_inter, 'images_inter', $productId);

    if( isset($item->merged->picture) )
      $parameterNameList[] = $this->createParameterName($item->merged->picture, 'picture', $productId);

    if( isset($item->merged->vid) )
      $parameterNameList[] = $this->createParameterName($item->merged->vid, 'vid', $productId);

    if( isset($item->merged->color) )
      $parameterNameList[] = $this->createParameterName($item->merged->color, 'color', $productId);

    if( isset($item->merged->old_color) )
      $parameterNameList[] = $this->createParameterName($item->merged->old_color, 'old_color', $productId);

    if( isset($item->merged->basis) )
      $parameterNameList[] = $this->createParameterName($item->merged->basis, 'basis', $productId);

    if( isset($item->merged->coating) )
      $parameterNameList[] = $this->createParameterName($item->merged->coating, 'coating', $productId);

    return $parameterNameList;
  }

  /**
   * @param $value
   * @param $paramNameSyncId
   * @param $productId
   *
   * @return ParameterName
   * @throws \argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException
   */
  private function createParameterName($value, $paramNameSyncId, $productId)
  {
    $parameterName = $this->storage->getParameterNameBySyncId($paramNameSyncId);
    $newParameterName = clone $parameterName;

    return $this->storage->createNewParameterName($productId, $newParameterName, $value);
  }

  /**
   * @param $parameterNameList []
   *
   * @return array
   */
/*  private function createWriterActions($parameterNameList)
  {
    $actions = [];

    $this->setWriterActionsParameterNameAndValue($actions, $parameterNameList);
    $this->setWriterActionsParameter($actions);

    //return [];

    return array_filter($actions, function (IWriteAction $action) {
      return !$action->isEmpty();
    });
  }*/

  private function setWriterActionsParameterNameAndValue(&$actions, $parameterNameList)
  {
    $newParameterNameList = [];
    $newParameterVariantList = [];

    /**
     * @var ParameterName[] $list
     */
    foreach($parameterNameList as $list)
    {
      foreach($list as $item)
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
    }

    $parameterWriter = new WriterAction(WriterAction::TYPE_INSERT, ParameterWriter::class);
    foreach($newParameterNameList as $newParamName)
    {
      $parameterWriter->addItem($newParamName);
    }

    $actions[] = $parameterWriter;

    $parameterWriter = new WriterAction(WriterAction::TYPE_INSERT, ParameterWriter::class);
    foreach($newParameterVariantList as $newVariant)
    {
      $parameterWriter->addItem($newVariant);
    }

    $actions[] = $parameterWriter;
  }

  /**
   * @param $actions
   */
  private function setWriterActionsParameter(&$actions)
  {
    $parameterWriter = new WriterAction(WriterAction::TYPE_INSERT, ParameterWriter::class);
    foreach($this->storage->getNewParameters() as $newParameter)
    {
      $parameterWriter->addItem($newParameter);
    }

    $actions[] = $parameterWriter;
  }
}