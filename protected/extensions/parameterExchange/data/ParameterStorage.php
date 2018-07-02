<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\data;

use argilla\catalog\dto\ProductParameterName;
use argilla\catalog\dto\ProductParameterVariant;
use argilla\ext\parameterExchange\repository\ProductParameterRepository;

class ParameterStorage
{
  /**
   * @var ProductParameterRepository
   */
  protected $repository;

  protected $parameterNameList;

  protected $parameterListGrouperByProduct;

  public function __construct()
  {
    $this->repository = new ProductParameterRepository();
    $this->fillStorage();
  }

  public function getParameterNameBySyncId($syncId)
  {
    foreach($this->parameterNameList as $item)
    {
      if( $item->syncId == $syncId )
        return $item;
    }

    $parameterName = new ProductParameterName();
    $parameterName->syncId = $syncId;

    $this->parameterNameList['new'.count($this->parameterNameList)] = $parameterName;

    return $parameterName;
  }

  public function fillVariant($variantList, ProductParameterName $parameterName)
  {
    if( !empty($variantList) )
    {
      if( is_array($variantList) )
      {
        foreach($variantList as $value)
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
            $variant = new ProductParameterVariant();
            $variant->name = $value;
            $variant->parameterId = $parameterName->id;

            $parameterName->variants['new'.count($parameterName->variants)] = $variant;
          }
        }
      }
      else
      {
        //$parameter->value = $variantList;
        //$parameter->variant = null;
      }
    }
  }

  /**
   * @param $productIdList
   */
  public function fillParameters($productIdList)
  {
    $parameters = $this->repository->getParameters($productIdList);

    $this->parameterListGrouperByProduct = [];
    foreach($parameters as $parameter)
    {
      $this->parameterListGrouperByProduct[$parameter->productId] = $parameter;
    }
  }

  /**
   * @param $productId
   * @param ProductParameterName[] $parameterNameList
   */
  public function createNewParameters($productId, $parameterNameList)
  {
    if( !isset($this->parameterListGrouperByProduct[$productId]) )
      $this->parameterListGrouperByProduct[$productId] = [];

    foreach($parameterNameList as $parameterName)
    {
      $index = !empty($parameterName->id)? $parameterName->id : 'new'.count($this->parameterListGrouperByProduct[$productId]);
      $this->parameterListGrouperByProduct[$productId][$index] = $parameterName;
    }
  }

  private function fillStorage()
  {
    $this->parameterNameList = $this->repository->getAllParameterNameWithVariants();
  }
}