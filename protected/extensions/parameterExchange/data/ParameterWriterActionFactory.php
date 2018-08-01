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
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException;
use argilla\ext\parameterExchange\writer\ParameterWriterAction;

class ParameterWriterActionFactory
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  /**
   * @var ParameterName[]
   */
  private $usedParameterNameList = [];

  public function __construct(ParameterStorage $storage)
  {
    $this->storage = $storage;
  }

  /**
   * @param JsonDto $item
   *
   * @return IActionScope[]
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
   * @return ParameterName[]
   */
  public function getUsedParameterNameList()
  {
    return $this->usedParameterNameList;
  }

  /**
   * @param JsonDto $item
   * @param $productId
   *
   * @return array
   * @throws ChangeParameterNameTypeException
   */
  private function createNewParameterData($item, $productId)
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

    return $parameterList;
  }

  private function getCurrentParameterData($productId)
  {
    return $this->storage->getParametersByProductId($productId);
  }

  /**
   * @param Parameter[] $currentParameters
   * @param Parameter[] $newParameters
   *
   * @return IActionScope[]
   */
  private function createActions($currentParameters, $newParameters)
  {
    $actions = [];

    if( empty($currentParameters) ) // Только новые парметры
    {
      $actions[] = $this->createInsertWriterAction($newParameters);
    }
    else if( !$this->compareParameters($currentParameters, $newParameters) ) // Если что-то изменилось
    {
      $actions[] = $this->createDeleteWriterAction($currentParameters);
      $actions[] = $this->createInsertWriterAction($newParameters);
    }

    return $actions;
  }

  /**
   * @param Parameter[] $parameters
   *
   * @return IActionScope
   */
  private function createInsertWriterAction($parameters)
  {
    $writerAction = new ActionScope(ActionScope::TYPE_INSERT, ParameterWriterAction::class);
    foreach($parameters as $parameter)
    {
      $writerAction->addItem($parameter);
      $this->setUsedParameter($parameter);
    }

    return $writerAction;
  }

  private function setUsedParameter(Parameter $parameter)
  {
    $this->usedParameterNameList[$parameter->parameterName->syncId] = $parameter->parameterName;
  }

  /**
   * @param Parameter[] $parameters
   *
   * @return IActionScope
   */
  private function createDeleteWriterAction($parameters)
  {
    $writerAction = new ActionScope(ActionScope::TYPE_DELETE, ParameterWriterAction::class);
    foreach($parameters as $parameter)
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