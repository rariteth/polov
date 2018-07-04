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
use argilla\catalog\dto\ParameterVariant;
use argilla\ext\parameterExchange\exception\ChangeParameterNameTypeException;
use argilla\ext\parameterExchange\repository\ProductParameterRepository;

class ParameterStorage
{
  /**
   * @var ProductParameterRepository
   */
  protected $repository;

  protected $parameterNameList;

  protected $parameterListGroupedByProduct;

  /**
   * @var ParameterList
   */
  protected $parameterList;

  /**
   * @var Parameter[]
   */
  protected $newParameterList = [];

  public function __construct()
  {
    $this->repository = new ProductParameterRepository();
    $this->fillStorage();
  }

  /**
   * @param $productIdList
   */
  public function fillParameters($productIdList)
  {
    $parameters = $this->repository->getParameters($productIdList);

    $this->newParameterList = [];
    unset($this->parameterList);
    $this->parameterList = new ParameterList();

    //$this->parameterListGroupedByProduct = [];
    foreach($parameters as $parameter)
    {
      $parameter->parameterName = $this->parameterNameList[$parameter->parameterId];
      if( !empty($parameter->variantId) )
      {
        $parameter->variant = $parameter->parameterName->variants[$parameter->variantId];
      }

      $this->parameterList->add($parameter);
      //$this->parameterListGroupedByProduct[$parameter->productId][$parameter->parameterId][$parameter->variantId.$parameter->value] = $parameter;
    }
  }

  /**
   * @param $productId
   *
   * @return Parameter[]|null
   */
  public function getParametersByProductId($productId)
  {
    return $this->parameterList->getAllByProductId($productId);
  }

  /**
   * @param $productId
   * @param $parameterName
   * @param $value
   *
   * @return ParameterName
   * @throws ChangeParameterNameTypeException
   */
  public function createNewParameterName($productId, ParameterName $parameterName, $value)
  {

    $parameters = [];
    // Не обработана ситуация смены тапа параметра, кидаем исключение

    // Список параметров
    if( is_array($value) )
    {
      $this->setParameterNameType($parameterName, ParameterName::CHECKBOX);
      $variants = $this->getVariants($value, $parameterName);

      foreach($variants as $variant)
      {
        $parameter = new Parameter();
        $parameter->parameterName = $parameterName;
        $parameter->productId = $productId;
        $parameter->variant = $variant;
        $parameters[] = $parameter;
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
        $parameters[] = $parameter;
      }
    }

    $parameterName->parameters = $parameters;

    //$this->setParameter($parameter);

    return $parameterName;
  }

  /**
   * @return array
   */
  public function getNewParameters()
  {
    return $this->newParameterList;
  }

  private function setParameter(Parameter $newParameter)
  {
    if( $parameter = $this->parameterList->find($newParameter) )
    {
      // проверить на изменение
      $e = 4;
    }
    else  //Создаем новый параметр
    {
      $this->parameterList->add($newParameter);
      $this->newParameterList[] = $newParameter;
    }
  }

  public function getParameterNameBySyncId($syncId)
  {
    foreach($this->parameterNameList as $item)
    {
      if( $item->syncId == $syncId )
        return $item;
    }

    $parameterName = new ParameterName();
    $parameterName->syncId = $syncId;

    $this->parameterNameList['new'.count($this->parameterNameList)] = $parameterName;

    return $parameterName;
  }

  /**
   * @param $valueList
   * @param ParameterName $parameterName
   *
   * @return array
   * @throws \Exception
   */
  public function getVariants($valueList, ParameterName $parameterName)
  {
    if( empty($valueList) )
      return [];

    if( !is_array($valueList) )
    {
      throw new \Exception('Параметр valueList должен быть массивом');
    }

    $variantList = [];

    foreach($valueList as $value)
    {
      $value = trim($value);

      $currentVariant = null;
      foreach($parameterName->variants as $variant)
      {
        if( $variant->name == $value )
        {
          $currentVariant = $variant;
          break;
        }
      }

      if( is_null($currentVariant) )
      {
        $variant = new ParameterVariant();
        $variant->name = $value;
        $variant->parameterId = $parameterName->id;
        $variant->parameterName = $parameterName;
        $index = 'new'.count($parameterName->variants);
        $parameterName->variants[$index] = $variant;
        $variantList[$index] = $variant;
      }
      else
      {
        $variantList[$currentVariant->id] = $currentVariant;
      }
    }

    return $variantList;
  }

  private function fillStorage()
  {
    $this->parameterNameList = $this->repository->getAllParameterNameWithVariants();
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