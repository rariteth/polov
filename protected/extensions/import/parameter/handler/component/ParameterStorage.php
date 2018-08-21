<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\parameter\handler\component;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\ParameterVariant;
use argilla\import\parameter\repository\ProductParameterRepository;

class ParameterStorage
{
  /**
   * @var ProductParameterRepository
   */
  protected $repository;

  protected $parameterNameList;

  /**
   * @var ParameterList
   */
  protected $parameterList;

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

    unset($this->parameterList);
    $this->parameterList = new ParameterList();

    foreach($parameters as $parameter)
    {
      $parameter->parameterName = $this->parameterNameList[$parameter->parameterId];
      if( !empty($parameter->variantId) )
      {
        $parameter->variant = $parameter->parameterName->variants[$parameter->variantId];
      }

      $this->parameterList->add($parameter);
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

  public function getParameterNameBySyncId($syncId)
  {
    foreach($this->parameterNameList as $item)
    {
      if( $item->syncId == $syncId )
        return $item;
    }

    $parameterName = new ParameterName();
    $parameterName->syncId = $syncId;
    $parameterName->visible = 1;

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
}