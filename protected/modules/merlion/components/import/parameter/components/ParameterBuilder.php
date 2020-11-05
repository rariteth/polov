<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\merlion\components\import\parameter\components;

use argilla\catalog\dto\ParameterGroup;
use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\Parameter;
use argilla\core\command\ICommand;
use argilla\import\parameter\command\ParameterCommandFactory;
use argilla\import\parameter\exception\ChangeParameterNameTypeException;
use argilla\import\parameter\handler\component\ParameterList;
use argilla\import\parameter\handler\component\ParameterStorage;
use argilla\modules\merlion\components\data\ParameterContainer;
use ArrayIterator;

class ParameterBuilder
{
  /**
   * @var ParameterStorage
   */
  private $storage;

  /**
   * @var ParameterName[]
   */
  private $usedParameterNameList = [];

  /**
   * @var ParameterCommandFactory
   */
  private $commandFactory;

  private $forcedParameterGroupId;

  public function __construct(ParameterStorage $storage)
  {
    $this->storage = $storage;
    $this->commandFactory = new ParameterCommandFactory();
  }

  /**
   * @param mixed $forcedParameterGroupId
   *
   * @return ParameterBuilder
   */
  public function setForcedParameterGroupId($forcedParameterGroupId)
  {
    $this->forcedParameterGroupId = $forcedParameterGroupId;

    return $this;
  }

  /**
   * @param $productId
   * @param ParameterContainer[] $items
   *
   * @return ICommand[]
   * @throws ChangeParameterNameTypeException
   */
  public function createParameterCommands($productId, $items)
  {
    $currentParameter = $this->getCurrentParameterData($productId);
    $newParameterData = $this->createNewParameterData($items, $productId);

    return $this->createCommands($currentParameter, $newParameterData);
  }

  /**
   * @return ParameterName[]
   */
  public function getUsedParameterNameList()
  {
    return $this->usedParameterNameList;
  }

  /**
   * @param ParameterContainer[] $items
   * @param $productId
   *
   * @return array
   * @throws ChangeParameterNameTypeException
   */
  private function createNewParameterData($items, $productId)
  {
    $parameterList = [];

    foreach($items as $item)
    {
      $this->createParameter($item->getValue(), $item->getSyncId(), $productId, $parameterList, $item->getName(), $item->getGroup());
    }

    return $parameterList;
  }

  private function convertTextToCheckbox($value)
  {
    if( is_array($value) )
      throw new \RuntimeException('Праметр уже имеет множественне значение');

    if( empty($value) )
      return null;

    return [$value];
  }

  private function getCurrentParameterData($productId)
  {
    return $this->storage->getParametersByProductId($productId);
  }

  /**
   * @param Parameter[] $currentParameters
   * @param Parameter[] $newParameters
   *
   * @return ICommand[]
   */
  private function createCommands($currentParameters, $newParameters)
  {
    $commands = [];

    if( empty($currentParameters) ) // Только новые парметры
    {
      $commands[] = $this->createInsertParameterCommand($newParameters);
    }
    else if( !$this->compareParameters($currentParameters, $newParameters) ) // Если что-то изменилось
    {
      $commands[] = $this->createDeleteParameterCommand($currentParameters);
      $commands[] = $this->createInsertParameterCommand($newParameters);
    }

    return $commands;
  }

  /**
   * @param Parameter[] $parameters
   *
   * @return ICommand
   */
  private function createInsertParameterCommand($parameters)
  {
    foreach($parameters as $parameter)
    {
      $this->setUsedParameter($parameter);
    }

    return $this->commandFactory->createInsertParameter(new ArrayIterator($parameters));
  }

  private function setUsedParameter(Parameter $parameter)
  {
    $this->usedParameterNameList[$parameter->parameterName->syncId] = $parameter->parameterName;
  }

  /**
   * @param Parameter[] $parameters
   *
   * @return ICommand
   */
  private function createDeleteParameterCommand($parameters)
  {
    return $this->commandFactory->createDeleteParameter(new ArrayIterator($parameters));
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
   * @param $name
   * @param ParameterGroup|null $group
   *
   * @return void
   * @throws ChangeParameterNameTypeException
   */
  private function createParameter($value, $paramNameSyncId, $productId, &$parameterList, $name, $group)
  {
    $parameterName = $this->storage->getParameterNameBySyncId($paramNameSyncId);

    if( empty($parameterName->name) )
    {
      $parameterName->name = $name;

      if( $group )
      {
        $cachedGroup = $this->storage->getParameterGroupBySyncId($group->syncId);
        if( empty($cachedGroup->name) )
        {
          $cachedGroup->name = $group->name;
        }

        $parameterName->group = $cachedGroup;
        $parameterName->groupId = $cachedGroup->id;
      }
      else
      {
        if( $this->forcedParameterGroupId )
          $parameterName->groupId = $this->forcedParameterGroupId;
      }
    }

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