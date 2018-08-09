<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\parameter\handler\component;

use argilla\catalog\dto\Parameter;

class ParameterList
{
  private $parameterList = [];

  private $parameterListByProduct = [];

  public function add(Parameter $parameter)
  {
    $this->parameterList[$this->createIndex($parameter)] = $parameter;
    $this->parameterListByProduct[$parameter->productId][] = $parameter;
  }

  public function find(Parameter $parameter)
  {
    $index = $this->createIndex($parameter);

    return isset($this->parameterList[$index]) ? $this->parameterList[$index] : null;
  }

  /**
   * @param $productId
   *
   * @return null|Parameter[]
   */
  public function getAllByProductId($productId)
  {
    return isset($this->parameterListByProduct[$productId]) ? $this->parameterListByProduct[$productId] : null;
  }

  /**
   * @return Parameter[]
   */
  public function getAll()
  {
    $this->sort();

    return $this->parameterList;
  }

  /**
   * @param Parameter[] $parameters
   */
  public function setList(array $parameters)
  {
    foreach($parameters as $parameter)
    {
      $this->add($parameter);
    }
  }

  /**
   * @return string
   */
  public function createHash()
  {
    $items = $this->getAll();
    return md5(implode('_', array_keys($items)));
  }

  private function sort()
  {
    ksort($this->parameterList);
  }

  private function createIndex(Parameter $parameter)
  {
    $index = [$parameter->productId];
    $index[] = $parameter->parameterName->syncId;

    if( isset($parameter->variant->name) )
      $index[] = $parameter->variant->name;
    else
      $index[] = $parameter->value;

    return implode('_', $index);
  }
}