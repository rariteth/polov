<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\parameter\handler\component;

use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\Parameter;
use argilla\core\command\ICommand;
use argilla\import\parameter\command\ParameterCommandFactory;
use argilla\import\parameter\dto\JsonDto;
use argilla\import\parameter\exception\ChangeParameterNameTypeException;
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

  public function __construct(ParameterStorage $storage)
  {
    $this->storage = $storage;
    $this->commandFactory = new ParameterCommandFactory();
  }

  /**
   * @param JsonDto $item
   *
   * @return ICommand[]
   * @throws ChangeParameterNameTypeException
   */
  public function createParameterCommands($item)
  {
    $productId = $item->merged->oboima_id;
    $currentParameter = $this->getCurrentParameterData($productId);
    $newParameterData = $this->createNewParameterData($item, $productId);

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

      if( in_array($syncId,  ['basis', 'coating', 'type_wall']) )
      {
        $value = $this->convertTextToCheckbox($value);
      }

      $this->createParameter($value, $syncId, $productId, $parameterList);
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