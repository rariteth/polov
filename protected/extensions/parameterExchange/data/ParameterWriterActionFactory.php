<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\parameterExchange\data;

use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\Parameter;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException;
use argilla\ext\parameterExchange\writer\ParameterWriter;

class ParameterWriterActionFactory
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  public function __construct(ParameterStorage $storage)
  {
    $this->storage = $storage;
  }

  /**
   * @param JsonDto $item
   *
   * @return IWriteAction[]
   * @throws ChangeParameterNameTypeException
   */
  public function createParameterWriterActions($item)
  {
    $productId = $item->merged->oboima_id;

    $currentParameter = $this->getCurrentParameterData($productId);
    $newParameterData = $this->createNewParameterData($item, $productId);

    return $this->createActions($currentParameter, $newParameterData);
  }

  /**
   * @param $item
   * @param $productId
   *
   * @return array
   * @throws ChangeParameterNameTypeException
   */
  private function createNewParameterData($item, $productId)
  {
    return $this->getParameterList($item, $productId);
  }

  private function getCurrentParameterData($productId)
  {
    return $this->storage->getParametersByProductId($productId);
  }

  /**
   * @param $currentParameter
   * @param $newParameterData
   *
   * @return IWriteAction[]
   */
  private function createActions($currentParameter, $newParameterData)
  {
    $actions = [];

    if( empty($currentParameter) ) // Только новые парметры
    {
      $actions[] = $this->createInsertWriterAction($newParameterData);
    }
    else if( !$this->compareParameters($currentParameter, $newParameterData) ) // Если что-то изменилось
    {
      $actions[] = $this->createDeleteWriterAction($currentParameter);
      $actions[] = $this->createInsertWriterAction($newParameterData);
    }

    return $actions;
  }

  /**
   * @param $newParameterData
   *
   * @return IWriteAction
   */
  private function createInsertWriterAction($newParameterData)
  {
    $writerAction = new WriterAction(WriterAction::TYPE_INSERT, ParameterWriter::class);
    foreach($newParameterData as $parameter)
    {
      $writerAction->addItem($parameter);
    }

    return $writerAction;
  }

  /**
   * @param $newParameterData
   *
   * @return IWriteAction
   */
  private function createDeleteWriterAction($newParameterData)
  {
    $writerAction = new WriterAction(WriterAction::TYPE_DELETE, ParameterWriter::class);
    foreach($newParameterData as $parameter)
    {
      $writerAction->addItem($parameter);
    }

    return $writerAction;
  }

  private function compareParameters($currentParameter, $newParameterData)
  {
    $currentParameterList = new ParameterList();
    $currentParameterList->setList($currentParameter);

    $newParameterList = new ParameterList();
    $newParameterList->setList($newParameterData);

    return $currentParameterList->createHash() == $newParameterList->createHash();
  }

  /**
   * @param JsonDto $item
   * @param $productId
   *
   * @return array
   * @throws ChangeParameterNameTypeException
   */
  private function getParameterList($item, $productId)
  {
    $parameterList = [];

    $exceptionList = [
      'oboima_id',
      'images_inter',
      'collection',
      'brand',
      'companion',
      'other_color'
    ];

    foreach($item->merged as $syncId => $value)
    {
      if( array_search($syncId, $exceptionList) !== false )
        continue;

      $this->createParameter($value, $syncId, $productId, $parameterList);
    }

/*
    if( isset($item->merged->room) )
      $this->createParameter($item->merged->room, 'room', $productId, $parameterList);

    if( isset($item->merged->picture) )
      $this->createParameter($item->merged->picture, 'picture', $productId, $parameterList);

    if( isset($item->merged->vid) )
      $this->createParameter($item->merged->vid, 'vid', $productId, $parameterList);

    if( isset($item->merged->color) )
      $this->createParameter($item->merged->color, 'color', $productId, $parameterList);

    if( isset($item->merged->old_color) )
      $this->createParameter($item->merged->old_color, 'old_color', $productId, $parameterList);

    if( isset($item->merged->basis) )
      $this->createParameter($item->merged->basis, 'basis', $productId, $parameterList);

    if( isset($item->merged->coating) )
      $this->createParameter($item->merged->coating, 'coating', $productId, $parameterList);*/

    return $parameterList;
  }

  /**
   * @param $value
   * @param $paramNameSyncId
   * @param $productId
   * @param $parameterList
   *
   * @return void
   * @throws ChangeParameterNameTypeException
   * @throws \Exception
   */
  private function createParameter($value, $paramNameSyncId, $productId, &$parameterList)
  {
    $parameterName = $this->storage->getParameterNameBySyncId($paramNameSyncId);

    // Список параметров
    if( is_array($value) )
    {
      $this->setParameterNameType($parameterName, ParameterName::CHECKBOX);
      $variants = $this->storage->getVariants($value, $parameterName);

      foreach($variants as $variant)
      {
        $parameter = new Parameter();
        $parameter->parameterName = $parameterName;
        $parameter->productId = $productId;
        $parameter->variant = $variant;
        $parameterList[] = $parameter;
      }
    }
    else // Текстовый параметр
    {
      $this->setParameterNameType($parameterName, ParameterName::TYPE);
      $value = trim($value);

      if( !empty($value) )
      {
        $parameter = new Parameter();
        $parameter->parameterName = $parameterName;
        $parameter->productId = $productId;
        $parameter->value = trim($value);
        $parameterList[] = $parameter;
      }
    }
  }

  /**
   * @param ParameterName $parameterName
   * @param $type
   *
   * @throws ChangeParameterNameTypeException
   */
  private function setParameterNameType(ParameterName $parameterName, $type)
  {
    if( empty($parameterName->id) )
    {
      $parameterName->type = $type;
    }
    else
    {
      if( $parameterName->type != $type )
      {
        throw new ChangeParameterNameTypeException();
      }
    }
  }
}